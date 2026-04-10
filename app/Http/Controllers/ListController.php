<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

use App\Models\User;

class ListController extends Controller
{
    public function __construct(Request $request, $query)
    {
        parent::__construct($request);
        $this->query = $query;
    }
    
    protected function getIndexView()
    {
        $control = $this->control;
        return $this->getView("app.$control.$control-index");
    }
    protected function getEditView()
    {
        $control = $this->control;
        return $this->getView("app.$control.$control-edit");
    }
    protected function getSuccessView($success)
    {
        $this->args['success'] = $success;
        return $this->getView("layouts.success-modal");
    }
    
    protected function selectList(&$query)
    {
        // $query = $query->select(['id', 'name']);
        // $this->whereSearch($query);
        // $this->orderBy($query);
    }
    
    protected function whereSearch(&$query, $fields=['id', 'name'])
    {
        $search = @$this->form['search'];
        if(!$search) return;
        $query = $query->where(function ($query) use ($fields, $search) {
            foreach($fields as $idx => $field) {
                if($idx == 0) {
                    $query = $query->where($field, 'like', "%$search%");
                } else {
                    $query = $query->orWhere($field, 'like', "%$search%");
                }
            }
        });
    }
    
    protected function whereSelect(&$query, $field, $name, $queryName)
    {
        $selectId = @$this->form[$field];
        if($selectId) {
            $query = $query->where($field, $selectId);
            $this->form[$name] = $queryName->find($selectId)->name;
        }
    }
    
    protected function orderBy(&$query, $column = 'id', $order = 'desc')
    {
        $sortColumn = $this->getForm('_list_sort_column', $column);
        $sortOrder = $this->getForm('_list_sort_order', $order);
        if($sortColumn) $query = $query->orderBy($sortColumn, $sortOrder);
    }
    
    /**
     * 一覧画面
     */
    public function index(Request $request)
    {
        $this->selectList($this->query);
        $this->orderBy($this->query, 'id', 'desc');
        $list = $this->query->limit(100)->get()->toArray();
        $this->args['list'] = $list;
        return $this->getIndexView();
    }
    
    /**
     * 登録画面
     */
    public function create(Request $request)
    {
        return $this->getEditView();
    }
    
    /**
     * 入力チェックルール
     * @return array
     */
    protected function getValidationRules() {
        // return ['name' => ['required', 'string', 'max:255']];
        return [];
    }
    
    protected function getErrors(&$form) {
        return null;
    }
    
    protected function getDuplicateErrors($query, $column, $columnName) {
        $value = @$this->form[$column];
        if(!$value) return null;
        $id = $this->getId();
        if($id) $query = $query->where('id', '<>', $id);
        if($query->select(['id'])->where($column, $value)->first()) {
            $message = \Lang::get("validation.unique", ['attribute' => $columnName]);
            return [ $column => $message ];
        }
        return null;
    }
    
    /**
     * 入力項目
     * @return array
     */
    protected function getInputs(&$form) {
        // return ['name' => $form['name']];
        return [];
    }
    
    protected function setReadOnly($flag = true) { $this->args['readOnly'] = $flag; }
    
    protected function getId() { return @$this->form['id']; }
    
    /**
     * 確認
     */
    public function confirm(Request $request)
    {
        $rules = $this->getValidationRules();
        if($rules && count($rules) > 0) {
            $validator = Validator::make($this->form, $rules);
            if ($validator->fails()) {
                //return redirect()->route($this->control . '.echo')->withErrors($validator)->withInput();
                $this->action = 'echo';
                return $this->getEditView()->withErrors($validator);
            }
        }
        $errors = $this->getErrors($this->form);
        if($errors && count($errors) > 0) {
            $messages = new MessageBag;
            foreach($errors as $field => $error) {
                $messages->add($field, $error);
            }
            $this->action = 'echo';
            return $this->getEditView()->withErrors($messages);
        }
        
        $this->setReadOnly();
        return $this->getEditView();
    }
    
    /**
     * 詳細画面
     */
    public function echo()
    {
        return $this->getEditView();
    }
    
    /**
     * 詳細画面
     */
    public function show($id)
    {
        $info = $this->query->find($id)->toArray();
        $this->setAll($info);
        $this->setReadOnly();
        return $this->getEditView();
    }
    
    /**
     * 編集画面
     */
    public function edit($id)
    {
        $info = $this->query->find($id)->toArray();
        $this->setAll($info);
        return $this->getEditView();
    }
    
    /**
     * 登録処理
     */
    public function store(Request $request)
    {
        $inputs = $this->getInputs($this->form);
        $this->query->create($inputs);
        if($this->modal) return $this->getSuccessView('store');
        return redirect()->route($this->control . '.index')->with(['success'=>'store']);
    }
    
    /**
     * 更新処理
     */
    public function update()
    {
        $inputs = $this->getInputs($this->form);
        $id = $this->getId();
        $this->query->where('id', $id)->update($inputs);
        if($this->modal) return $this->getSuccessView('update');
        return redirect()->route($this->control . '.index')->with(['success'=>'update']);
    }
    
    /**
     * 削除処理
     */
    public function delete()
    {
        $id = $this->getId();
        $this->query->where('id', $id)->delete();
        if($this->modal) return $this->getSuccessView('delete');
        return redirect()->route($this->control . '.index')->with(['success'=>'delete']);
    }
}
