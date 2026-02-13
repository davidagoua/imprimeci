<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $order = $this->route('order');
        $resteAPayer = $order->resteAPayer();

        return [
            'montant' => [
                'required',
                'numeric',
                'min:1',
                'max:' . max($resteAPayer, 1), // Pour éviter erreur si reste = 0
            ],
            'moyen_paiement' => [
                'required',
                Rule::in(['especes', 'mobile_money', 'cheque', 'virement', 'carte']),
            ],
            'reference' => ['nullable', 'string', 'max:255'],
            'date_paiement' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'montant.max' => 'Le montant ne peut pas dépasser le reste à payer.',
            'date_paiement.before_or_equal' => 'La date de paiement ne peut pas être dans le futur.',
        ];
    }
}
