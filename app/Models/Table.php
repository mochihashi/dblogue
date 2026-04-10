<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class Table extends Model
{
    protected $table = 'information_schema.tables';
    
    public function setSchema($schema) {
        if(env($schema . '_DB_DATABASE')) {
            Config::set("database.connections.$schema.driver", "mysql");
            Config::set("database.connections.$schema.host", env($schema . '_DB_HOST', '127.0.0.1'));
            Config::set("database.connections.$schema.port", env($schema . '_DB_PORT', '3306'));
            Config::set("database.connections.$schema.database", env($schema . '_DB_DATABASE'));
            Config::set("database.connections.$schema.username", env($schema . '_DB_USERNAME'));
            Config::set("database.connections.$schema.password", env($schema . '_DB_PASSWORD'));
            $this->schema = env($schema . '_DB_DATABASE');
        } else {
            $this->schema = $schema;
        }
        $this->setConnection($schema);
        $this->connectionName = $schema;
        return $this;
    }
    public function getSchema() { return $this->schema; }
    
    private function newTable() {
        $table = new Table();
        $table->setConnection($this->connectionName);
        return $table;
    }
    
    public function getColumnList() {
        $query = $this->newTable()->setTable('information_schema.columns');
        $list = $query->where('TABLE_SCHEMA', $this->getSchema())
        ->where('TABLE_NAME', $this->getTable())
        ->where('COLUMN_NAME', '<>', 'password')
        ->select(['COLUMN_NAME', 'DATA_TYPE'])->orderBy('ORDINAL_POSITION', 'asc')->get()->toArray();
        return array_column($list, 'DATA_TYPE', 'COLUMN_NAME');
    }
    
    public function getTableList() {
        $query = $this->newTable()->setTable('information_schema.tables');
        $list = $query->where('TABLE_SCHEMA', $this->getSchema())->where('TABLE_TYPE', '<>', 'VIEW')
        ->select(['TABLE_NAME'])->orderBy('TABLE_NAME', 'asc')->get()->toArray();
        return array_column($list, 'TABLE_NAME', 'TABLE_NAME');
    }
    
    public function getTableListByColumn($column) {
        $query = $this->newTable()->setTable('information_schema.columns');
        $list = $query->where('TABLE_SCHEMA', $this->getSchema())->where('COLUMN_NAME', $column)
        ->select(['TABLE_NAME'])->orderBy('TABLE_NAME', 'asc')->get()->toArray();
        return array_column($list, 'TABLE_NAME', 'TABLE_NAME');
    }
    
    public function getTableColumnListLike($columnLike) {
        $query = $this->newTable()->setTable('information_schema.columns');
        $list = $query->where('TABLE_SCHEMA', $this->getSchema())->where('COLUMN_NAME', 'like', $columnLike)
        ->select(['TABLE_NAME', 'COLUMN_NAME'])->orderBy('TABLE_NAME', 'asc')->get()->toArray();
        return $list;
    }
}
