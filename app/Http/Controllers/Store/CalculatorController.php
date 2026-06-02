<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\CalculatorBank;
use App\Models\CalculatorFactor;
use App\Models\Car;
use App\Models\CalculatorLead;
use App\Services\TwilioOtpService;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CalculatorController extends Controller
{
    public function __invoke(): View
    {
        $locale = app()->getLocale();

        $banks = CalculatorBank::query()->activeOrdered()->get();

        $factors = CalculatorFactor::query()->activeOrdered()->get()->groupBy('type');

        $cars = Car::query()
            ->with('brand')
            ->where('is_active', true)
            ->orderByDesc('id')
            ->get();

        $config = [
            'banks' => $banks->map(fn (CalculatorBank $b) => [
                'id'   => $b->id,
                'name' => $b->name,
                'rate' => (float) $b->annual_rate,
            ])->values(),
            'genders' => $factors->get(CalculatorFactor::TYPE_GENDER, collect())->map(fn (CalculatorFactor $f) => [
                'id'   => $f->id,
                'code' => $f->code,
                'label'=> $f->labelForLocale($locale),
                'adj'  => (float) $f->rate_adjustment,
            ])->values(),
            'ageBands' => $factors->get(CalculatorFactor::TYPE_AGE_BAND, collect())->map(fn (CalculatorFactor $f) => [
                'id'    => $f->id,
                'code'  => $f->code,
                'label' => $f->labelForLocale($locale),
                'min'   => $f->min_age,
                'max'   => $f->max_age,
                'adj'   => (float) $f->rate_adjustment,
            ])->values(),
            'salaries' => $factors->get(CalculatorFactor::TYPE_SALARY_BAND, collect())->map(fn (CalculatorFactor $f) => [
                'id'   => $f->id,
                'code' => $f->code,
                'label'=> $f->labelForLocale($locale),
                'adj'  => (float) $f->rate_adjustment,
            ])->values(),
            'employments' => $factors->get(CalculatorFactor::TYPE_EMPLOYMENT, collect())->map(fn (CalculatorFactor $f) => [
                'id'   => $f->id,
                'code' => $f->code,
                'label'=> $f->labelForLocale($locale),
                'adj'  => (float) $f->rate_adjustment,
            ])->values(),
        ];

        return view('store.calculator', [
            'calculatorBanks' => $banks,
            'calculatorConfig'=> $config,
            'cars'            => $cars,
        ]);
    }

    /**
     * إرسال OTP إلى رقم الجوال عبر Twilio.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // حفظ الاسم في session مؤقتاً
        session(['otp_pending_name' => $validated['name']]);

        $service = app(TwilioOtpService::class);
        $result  = $service->sendOtp($validated['phone']);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * التحقق من كود OTP وفتح الحاسبة + حفظ Lead.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'code'  => 'required|string|size:6',
        ]);

        $service = app(TwilioOtpService::class);
        $result  = $service->verifyOtp($validated['phone'], $validated['code']);

        if (!$result['success']) {
            return response()->json($result, 422);
        }

        // حفظ الـ Lead بعد التحقق الناجح
        $name = session('otp_pending_name', '');
        session()->forget('otp_pending_name');

        $lead = CalculatorLead::create([
            'name'    => $name,
            'phone'   => $validated['phone'],
            'details' => [
                'page'            => 'calculator_page',
                'otp_verified_at' => now()->toISOString(),
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => __('تم التحقق بنجاح. يمكنك الآن استخدام الحاسبة.'),
            'lead_id' => $lead->id,
        ]);
    }

    /**
     * حفظ Lead مباشر (احتياطي - غير مستخدم مع OTP).
     */
    public function saveLead(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'car_id'  => 'nullable|exists:cars,id',
            'details' => 'nullable|array',
        ]);

        $lead = CalculatorLead::create($validated);

        return response()->json([
            'success' => true,
            'message' => __('تم تسجيل بياناتك بنجاح. يمكنك الآن استخدام الحاسبة.'),
            'lead_id' => $lead->id,
        ]);
    }
}
