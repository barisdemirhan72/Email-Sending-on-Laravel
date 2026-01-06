<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\Mail; // Mail özelliğini kullanabilmek için gerekli [cite: 95]

Route::get('/test-email', function () { // Tarayıcıdan bu adrese girdiğinizde çalışır 
    
    // Basit bir metin gönderir [cite: 8, 97]
    Mail::raw('This is a test email for "Object-Oriented Programming"!', function ($message) {
        $message->to('demirhanb779@gmail.com') // Buraya e-postayı hangi adrese göndermek istiyorsanız onu yazın [cite: 98]
                ->subject('Laravel Test'); // E-postanın konusu [cite: 100]
    });

    return 'Mail has been sent successfully!'; // İşlem bittiğinde ekranda bu yazı çıkar 
});