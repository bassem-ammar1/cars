<?php

abstract class Model{
     protected static string $table;
     protected static string $primary_key= "id";     
     protected static array  $fields;

     public static function find(mysqli $connection , string $id){
        $sql = sprintf("SELECT FROM %s WHERE %s=?",static::$table,static::$primary_key);
        $query=$connection ->prepare($sql);
        $query ->bind_param("i",$id);
        $query ->execute();
        $data = $query->get_result()->fetch_assoc();
        return $data ? new static($data) : null ;
      }
    

     public static function findAll(mysqli $connection){
        $sql = sprintf(" SELECT * FROM %s ",
        static::$table);

        $query = $connection->prepare($sql);
        $query->execute();
        $data = $query ->get_result() ->fetch_assoc();
        return $data ? new static($data) : null ;

     }

     //to be used in the bind param
     private static function detectType($value):string{
        return match(gettype($value)){
        'integer' => 'i',
        'string'  => 's',
    
    };
 }

     public static function post(mysqli $connection ,array $fields){
        $columns='';
        $b_param='';
        $types="";
        $values=[];

        foreach($fields as $key=>$value){
            $columns.="$key,";
            $b_param.="?,";
            $types.=detectType($value);
            $values[]=$value;
        }
        //nsheel l , lzyede
        $columns=rtrim($columns,",");
        $b_param=rtrim($b_param,",");
        $sql = sprintf("INSERT INTO %s ($columns) VALUES($b_param)",
        static::$table);
        $query= $connection->prepare($sql);
        $query->bind_param($types,...$values)
        if($query->execute()){
            echo "added successfully";
        }else{
            echo "failed to add";
        }
     }


     public static function read(mysqli $connection){
        $sql=sprintf("SELECT * FROM %s",static::$table);
        $query=$connection->prepare($sql);
        $query->execute();
        $data=$query->get_result()->fetch_assoc();
        
        return $data ? new static($data) : null ;
     }


      







}




?>