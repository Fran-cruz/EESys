<?php

namespace Electricos\Store\Http\Controllers;

use Electricos\Store\Http\Requests\MobileLoginRequest;
use Electricos\Store\Http\Requests\MobileForgotPasswordRequest;
use Electricos\Store\Http\Requests\MobileRegistrationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Webkul\Customer\Models\Customer;
use Webkul\Customer\Repositories\CustomerGroupRepository;

class MobileAuthController
{
    public function __construct(protected CustomerGroupRepository $customerGroupRepository) {}

    public function register(MobileRegistrationRequest $request): JsonResponse
    {
        $customer = Customer::create([
            ...$request->validated(),
            'password' => Hash::make($request->string('password')->toString()),
            'api_token' => Str::random(80),
            'customer_group_id' => $this->customerGroupRepository->findOneWhere(['code' => 'general'])->id,
            'channel_id' => core()->getCurrentChannel()->id,
            'is_verified' => ! (bool) core()->getConfigData('customer.settings.email.verification'),
            'status' => 1,
        ]);

        return $this->tokenResponse($customer, 201);
    }

    public function login(MobileLoginRequest $request): JsonResponse
    {
        $customer = Customer::where('email', $request->string('email')->toString())
            ->where('channel_id', core()->getCurrentChannel()->id)
            ->first();

        if (! $customer || ! Hash::check($request->string('password')->toString(), $customer->password)) {
            return response()->json(['message' => 'Las credenciales no son válidas.'], 422);
        }

        if (! $customer->status || $customer->is_suspended) {
            return response()->json(['message' => 'La cuenta no está disponible.'], 403);
        }

        return $this->tokenResponse($customer);
    }

    public function forgotPassword(MobileForgotPasswordRequest $request): JsonResponse
    {
        $response = Password::broker('customers')->sendResetLink([
            'email' => $request->string('email')->toString(),
        ]);

        if ($response === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'El enlace de recuperación fue enviado.']);
        }

        return response()->json(['message' => 'No se pudo enviar el enlace de recuperación.'], 422);
    }

    public function me(): JsonResponse
    {
        return response()->json(['data' => request()->user()]);
    }

    public function logout(): JsonResponse
    {
        request()->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }

    protected function tokenResponse(Customer $customer, int $status = 200): JsonResponse
    {
        return response()->json([
            'token' => $customer->createToken('mobile-app', ['mobile'])->plainTextToken,
            'token_type' => 'Bearer',
            'data' => $customer,
        ], $status);
    }
}
