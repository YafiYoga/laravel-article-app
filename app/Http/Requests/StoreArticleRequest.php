<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize()
    {
        return true; // pastikan middleware auth mengamankan route
    }

    public function rules()
    {
        return [
            'title' => 'required|max:255',
            'image' => 'required|image', // harus file gambar saat create
            'deskripsi' => 'required',
        ];
    }
}
