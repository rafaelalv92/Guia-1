<?php
 
namespace App\Dominio;
 
/**
 * Nota también hereda de Item e implementa Priorizable,
 * igual que Tarea -- pero representa algo distinto:
 * una nota fija, sin columna en el tablero.
 */
class Nota extends Item implements Priorizable
{
    public function estado(): string
    {
        return "Nota fija";
    }
 
    public function prioridad(): int
    {
        return 5;
    }
} 