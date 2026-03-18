<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make(
            $data,
            [
                'fio' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^[А-Яа-яЁё]+ [А-Яа-яЁё]+ [А-Яа-яЁё]+$/u',
                    function ($attribute, $value, $fail) {
                        if (strpos($value, '  ') !== false) {
                            $fail('ФИО не должно содержать два пробела подряд.');
                        }

                        if (substr_count($value, ' ') !== 2) {
                            $fail('Введите фамилию, имя и отчество через один пробел.');
                        }
                    },
                ],
                'login' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z]+$/', 'unique:users,login'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
                'consent' => ['accepted'],
            ],
            [],
            [
                'fio' => 'ФИО',
                'login' => 'логин',
                'email' => 'email',
                'password' => 'пароль',
                'consent' => 'согласие',
            ]
        );
    }

    protected function create(array $data)
    {
        return User::create([
            'fio' => $data['fio'],
            'login' => $data['login'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => false,
        ]);
    }
}
