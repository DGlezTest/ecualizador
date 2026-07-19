<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Bug;

class BugActualizadoNotification extends Notification
{
    use Queueable;

    protected $bug;
    protected $mensaje;

    public function __construct(Bug $bug, string $mensaje)
    {
        $this->bug = $bug;
        $this->mensaje = $mensaje;
    }

    // Definimos que se guardará en la base de datos local
    public function via($notifiable)
    {
        return ['database'];
    }

    // Estructura de datos JSON que leerá la interfaz
    public function toArray($notifiable)
    {
        return [
            'bug_id' => $this->bug->id,
            'proyecto' => $this->bug->proyecto,
            'titulo' => $this->bug->titulo,
            'mensaje' => $this->mensaje,
        ];
    }
}