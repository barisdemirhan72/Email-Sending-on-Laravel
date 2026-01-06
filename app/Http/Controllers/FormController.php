<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // [cite: 64, 156]
use App\Mail\FormSubmissionMail; // [cite: 63, 156]

class FormController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Formdan gelen verileri değişkene atıyoruz
        $formData = $request->all(); // 

        // 2. Rehberdeki o kod bloğunu buraya ekliyoruz:
        // Bu satır e-postayı oluşturur ve gönderir [cite: 65, 163]
        Mail::to('recipient@example.com')->send(new FormSubmissionMail($formData)); 

        // 3. Kullanıcıyı bir mesajla geri yönlendiriyoruz
        return back()->with('success', 'E-posta başarıyla gönderildi!'); // [cite: 164]
    }
}