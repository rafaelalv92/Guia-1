<?php
 
namespace App\Dominio;
 
class Comentario extends Item implements Priorizable
{
    public function estado(): string
    {
        return "Escribir un comentario";
    }
 
    public function prioridad(): int
    {
        return 6;
    }
} 