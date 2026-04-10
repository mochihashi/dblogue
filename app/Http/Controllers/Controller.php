<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct(Request $request, $needsAuth=true)
    {
        if($needsAuth) {
            $this->middleware('auth');
        }
        $this->args = array();
        $this->form = $request->all();
        
        $route = $request->route()->getName();
        list($control, $action) = explode('.', $route);
        $this->control = $control;
        $this->action = $action;
        $this->modal = @$this->form['_modal'];
        $this->select = @$this->form['_select'];
    }
    
    protected function getArgs() {
        $this->args['control'] = $this->control;
        $this->args['action'] = $this->action;
        $this->args['form'] = $this->form;
        $this->args['modal'] = $this->modal;
        $this->args['select'] = $this->select;
        return $this->args;
    }
    
    protected function getView($viewName) { return view($viewName, $this->getArgs()); }
    
    protected function setAll($map) {
        if(!$map) return;
        foreach($map as $k => $v) {
            $this->form[$k] = $v;
        }
    }
    
    protected function getForm($key, $defaultValue = null, $setsForm = true) {
        $value = @$this->form[$key];
        if($value) return $value;
        $value = $defaultValue;
        if($setsForm) $this->form[$key] = $value;
        return $value;
    }
}
