<?php

namespace App\Http\Controllers\Table;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\ListController;
use App\Models\Table;

class TableController extends ListController
{
    public function __construct(Request $request)
    {
        $table = $request->get('table');
        $schema = $request->get('schema');
        if(!$schema) $schema = $request->session()->get('schema');
        if(!$schema) $schema = array_key_first(text2array(env('DB_SCHEMA_LIST')));
        $request->session()->put('schema', $schema);
        $query = (new Table())->setSchema($schema);
        if($table) $query->setTable($table);
        parent::__construct($request, $query);
        $this->schema = $schema;
        $this->table = $table;
        $this->args['schema'] = $schema;
        $this->args['table'] = $table;
    }
    
    private function newTable() {
        $query = new Table();
        $query->setSchema($this->schema);
        $query->setTable($this->table);
        return $query;
    }
    
    public function index(Request $request)
    {
        $query = $this->query;
        if(!$this->table) {
            // テーブル一覧
            $this->form['schema'] = $this->schema;
            $tables = $query->getTableList();
            $linkTables = $query->getTableColumnListLike('%_id');
            $id2tables = $this->getId2Tables($tables);
            
            $query = $query->where('table_schema', $query->getSchema())->where('table_type', '<>', 'VIEW')
            ->select([
                'TABLE_NAME', 'TABLE_ROWS', 'AVG_ROW_LENGTH', 'AUTO_INCREMENT'
            ]);
            $this->whereSearch($query, ['TABLE_NAME']);
            $this->orderBy($query, 'TABLE_NAME', 'asc');
            $list = $query->limit(500)->get()->toArray();
            $this->args['list'] = $list;
            
            // ER
            $searchTables = array_column($list, 'TABLE_NAME', 'TABLE_NAME');
            $nodes = $searchTables;
            $edges = array();
            foreach($linkTables as $linkTable) {
                $from = $linkTable['TABLE_NAME'];
                $column = $linkTable['COLUMN_NAME'];
                $to = @$id2tables[$column];
                if(!$to) continue;
                if(!@$searchTables[$from] && !@$searchTables[$to]) continue;
                $nodes[$from] = $from;
                $nodes[$to] = $to;
                $edges[] = [$from, $to];
            }
            $this->args['nodes'] = $nodes;
            $this->args['edges'] = $edges;
            
            return $this->getView("app.table.table-index");
            
        } else {
            // 指定されたテーブルのデータ
            $columns = $query->getColumnList();
            $tables = $query->getTableListByColumn('id');
            $nameTables = $query->getTableListByColumn('name');
            $id2tables = $this->getId2Tables($tables);
            
            // 検索条件
            foreach($columns as $column => $type) {
                if(isset($id2tables[$column])) {
                    $this->whereSelect($query, $column, $column . '_name', $this->newTable()->setTable($id2tables[$column]));
                } else if($type == 'date' || $type == 'datetime' || $type == 'timestamp') {
                    $from = @$this->form[$column . '_from'];
                    if($from) $query = $query->where($column, '>=', $from);
                    $to = @$this->form[$column . '_to'];
                    if($to) $query = $query->where($column, '<', (new DateTime($to))->modify("1 day")->format('Y-m-d'));
                } else if(substr($type, -3) == 'int' || $type == 'float' || $type == 'double') {
                    $from = @$this->form[$column . '_from'];
                    if($from) $query = $query->where($column, '>=', is_numeric($from) ? $from : intval($from));
                    $to = @$this->form[$column . '_to'];
                    if($to) $query = $query->where($column, '<=', is_numeric($to) ? $to : intval($to));
                } else {
                    $search = @$this->form[$column];
                    if($search) $query = $query->where($column, 'like', "%$search%");
                }
            }
            
            if(@$columns['id']) $this->orderBy($query, 'id', 'desc');
            else $this->orderBy($query, '', 'asc');
            $this->args['columns'] = $columns;
            $this->args['tables'] = $tables;
            $this->args['id2tables'] = $id2tables;
            $list = $query->limit(100)->get()->toArray();
            $this->args['list'] = $list;
            
            // 一覧の「〜_id」に名前をつける
            foreach($columns as $column => $type) {
                $master = @$id2tables[$column];
                if(!$master) continue;
                if(!@$nameTables[$master]) continue;
                $ids = array_column($list, $column, $column);
                $nameList = $this->newTable()->setTable($master)->whereIn('id', $ids)->select(['id', 'name'])->get()->toArray();
                $nameMap = array_column($nameList, 'name', 'id');
                $this->form[$column . '_map'] = $nameMap;
            }
            
            
            return $this->getView("app.table.table-data");
        }
    }
    
    private function getId2Tables(&$tables) {
        $id2tables = array();
        foreach($tables as $tableName) {
            $column = self::toSingle($tableName) . '_id';
            $id2tables[$column] = $tableName;
        }
        return $id2tables;
    }
    
    static function toSingle($tableName) {
        if(substr($tableName, -1) != 's') return $tableName;
        return substr($tableName, 0, -1);
    }
    
    public function show($id)
    {
        $query = $this->query;
        
        $columns = $query->getColumnList();
        $tables = $query->getTableListByColumn('id');
        $id2tables = $this->getId2Tables($tables);
        
        $this->args['columns'] = $columns;
        $this->args['tables'] = $tables;
        $this->args['id2tables'] = $id2tables;
        
        $this->args['disableEdit'] = true;
        $this->args['disableDelete'] = true;
        
        $info = $query->find($id);
        if($info) $this->setAll($info->toArray());
        
        // 「〜_id」に名前をつける
        foreach($columns as $column => $type) {
            $value = @$this->form[$column];
            if(!$value) continue;
            if(isset($id2tables[$column])) {
                $this->form[$column . '_name'] = $this->newTable()->setTable($id2tables[$column])->find($value)->name;
            }
        }
        
        // ドリルダウン
        if(@$columns['id']) {
            $column = self::toSingle($this->table) . '_id';
            $childTables = $query->getTableListByColumn($column);
            $this->args['childColumn'] = $column;
            $this->args['children'] = $childTables;
        }
        
        $this->setReadOnly();
        return $this->getEditView();
    }
}
