<?php

namespace App\Http\Requests\Admin;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReportRequest extends FormRequest
{
    /**
     * Batasi rentang "per tanggal" supaya render PDF tidak meledak.
     */
    private const MAX_RANGE_DAYS = 366;

    public function rules(): array
    {
        $monthly = $this->isMonthly();

        return [
            'mode' => ['required', Rule::in(['month', 'date'])],
            'month' => [Rule::requiredIf($monthly), 'nullable', 'integer', 'between:1,12'],
            'year' => [Rule::requiredIf($monthly), 'nullable', 'integer', 'between:2000,'.now()->year],
            'from' => [Rule::requiredIf(! $monthly), 'nullable', 'date_format:Y-m-d'],
            'to' => [Rule::requiredIf(! $monthly), 'nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ];
    }

    public function attributes(): array
    {
        return [
            'month' => 'bulan',
            'year' => 'tahun',
            'from' => 'tanggal awal',
            'to' => 'tanggal akhir',
        ];
    }

    public function isMonthly(): bool
    {
        return $this->input('mode') === 'month';
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->isMonthly() || $validator->errors()->isNotEmpty()) {
                return;
            }

            // diffInDays di Carbon 3 menghasilkan nilai bertanda, jadi ambil nilai mutlak.
            $rangeDays = abs($this->dateFrom('to')->diffInDays($this->dateFrom('from')));

            if ($rangeDays >= self::MAX_RANGE_DAYS) {
                $validator->errors()->add('to', 'Rentang tanggal maksimal '.self::MAX_RANGE_DAYS.' hari.');
            }
        });
    }

    /**
     * Batas bawah hari untuk satu sisi rentang tanggal.
     */
    public function dateFrom(string $key): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', (string) $this->input($key))->startOfDay();
    }
}
