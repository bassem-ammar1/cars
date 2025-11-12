<?php
include("Model.php");

class Car extends Model {
    private int $id;
    private string $name;
    private string $year;
    private string $color;
protected static $table ="cars";

    public function __construct($data){
        $this->id = $data["id"];
        $this->name = $data["name"];
        $this->year = $data["year"];
        $this->color = $data["color"];
    }

      public function getID(){
        return $this->id;
    }

     public function setName($name){
        $this->name = $name;
    }

public function getName(){
        return $this->name;
    }

    public function setColor($color){
        $this->color = $color;
    }

    public function getColor(){
        return $this->color;
    }

    public function __toString(){
        return $this->id . " | " . $this->name . " | " . $this->year . " | " . $this->color;
    }

    public function toArray(){
        return ["id" => $this->id,"name" => $this->name,"year" => $this->year,"color" => $this->color];
    }

    public function update($connection){
        $sql = sprintf("UPDATE %s SET name=?, year=?, color=? WHERE id=?", static::$table );
        $query = $connection->prepare($sql);
        $query->bind_param("sssi", $this->name, $this->year, $this->color, $this->id);
        $query->execute();
    }

    public function delete($connection){
        $sql = sprintf("DELETE FROM %s WHERE id=?",static::$table);
        $query = $connection->prepare($sql);
        $query->bind_param("i",$this->id);
        $query->execute();
    }
}