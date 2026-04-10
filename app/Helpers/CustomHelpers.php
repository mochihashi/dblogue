<?php

if (!function_exists('lang')) {
    function lang($keys) : string
    {
        $locale = config('app.locale');
        
        $keys = explode(' ', $keys);
        $names = array();
        foreach($keys as $key) {
            if(strlen($key) == 0) continue;
            $name = \Lang::get($key);
            $names[] = $name;
        }
        
        if($locale == 'ja') {
            $names = implode('', $names);
        } else {
            $names = implode(' ', $names);
        }
        return $names;
    }
}

if (!function_exists('text2array')) {
    function text2array($text, $comma=',', $eq=':') : array
    {
        $map = array();
        $kvs = explode($comma, $text);
        foreach($kvs as $kv) {
            if(!$kv) continue;
            $kv = explode($eq, $kv);
            if(count($kv) == 1) {
                $map[$kv[0]] = $kv[0];
            } else {
                $map[$kv[0]] = $kv[1];
            }
        }
        return $map;
    }
}

if (!function_exists('substr_if_overflow')) {
    function substr_if_overflow($text, $maxLen=256, $add = ' ...') : string
    {
        $len = mb_strlen($text);
        if($len == 0) return '';
        if($len <= $maxLen) return $text;
        return mb_substr($text, 0, $maxLen) . $add;
    }
}
