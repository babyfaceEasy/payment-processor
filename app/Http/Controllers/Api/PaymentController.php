<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\DTOs\Payment\PaymentRequestDto;
use App\Services\Payment\PaymentManager;
use App\Exceptions\PaymentProcessingException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(protected PaymentManager $pm) {}

    /**
     * Create a new payment
     */
    public function store(Request $request): JsonResponse
    {
        $dto = PaymentRequestDto::fromArray($request->all());

        try {
            $dto->validate();

            $gateway = $this->pm->gateway();

            $payload = $dto->toArray();

            $resp = $gateway->createPayment($payload);

            return response()->json($resp['body'], $resp['status_code'] >= 200 && $resp['status_code'] < 300 ? 201 : 400);
        } catch (PaymentProcessingException $e) {
            return response()->json(['error' => $e->getMessage(), 'payload' => $e->getPayload()], 500);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unexpected error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get payment status
     */
    public function show(string $transactionId): JsonResponse
    {
        try {
            $gateway = $this->pm->gateway();
            $resp = $gateway->getPaymentStatus($transactionId);
            return response()->json($resp['body'], $resp['status_code']);
        } catch (PaymentProcessingException $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle webhook from Transvoucher
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $sig = $request->header('X-Signature');

        $gateway = $this->pm->gateway();
        if (!$gateway->verifyWebhook($payload, "null")) {
            return response()->json(['error' => 'invalid signature'], 400);
        }

        //

        // Process webhook (in real app: queue it for async processing)
        return response()->json(['ok' => true]);
    }
}
