<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use App\Http\Controllers\ListController;
use App\Models\User;

class UserController extends ListController
{
    public function __construct(Request $request)
    {
        parent::__construct($request, new User());
    }
    
    protected function selectList(&$query)
    {
        $this->whereSearch($query);
    }
    
    protected function getValidationRules() {
        $rules = [
            'name' => 'required',
            'email' => 'required|email|max:255',
        ];
        if(!$this->getId() || @$form['password']) $rules['password'] = 'required|min:8';
        return $rules;
    }
    
    protected function getErrors(&$form) {
        $error = $this->getDuplicateErrors(User::query(), 'name', lang('user name')); if($error) return $error;
        $error = $this->getDuplicateErrors(User::query(), 'email', lang('email')); if($error) return $error;
        return null;
    }
    
    protected function getInputs(&$form) {
        $inputs = [
            'name' => $form['name'],
            'email' => $form['email'],
            'remarks' => $form['remarks'],
        ];
        if(@$form['password']) $inputs['password'] = Hash::make($form['password']);
        return $inputs;
    }
}
