@extends('layouts.edit')

@section('title')
{{ __('user') }}
@endsection

@section('fields')
    @component('components.fields.field-edit', ['title' => lang('user name'), 'field' => 'name', 'attr' => 'required', 'errors' => @$errors])
      @include('components.inputs.text', ['field' => 'name', 'attr' => 'required autocomplete="name" autofocus'])
    @endcomponent
    
    @component('components.fields.field-edit', ['title' => lang('email'), 'field' => 'email', 'attr' => 'required', 'errors' => @$errors])
      @include('components.inputs.text', ['field' => 'email', 'attr' => 'required autocomplete="email"'])
    @endcomponent
    
    @if($action != 'show')
    	@php $requied = @$form['id'] ? '' : 'required'; @endphp
        @component('components.fields.field-edit', ['title' => lang('password'), 'field' => 'password', 'attr' => $requied, 'errors' => @$errors])
          @include('components.inputs.text', ['field' => 'password', 'attr' => $requied])
          @if(@$form['id'])
            <small class="form-hint">変更する場合のみ入力してください。</small>
          @endif
        @endcomponent
    @endif
    
    @component('components.fields.field-edit', ['title' => lang('remarks'), 'field' => 'remarks', 'errors' => @$errors])
      @include('components.inputs.textarea', ['field' => 'remarks'])
    @endcomponent
@endsection
