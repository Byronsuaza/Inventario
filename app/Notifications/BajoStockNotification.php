<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BajoStockNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Producto $producto
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Alerta: Producto con bajo stock')
            ->line("El producto {$this->producto->nombre} (Código: {$this->producto->codigo}) tiene bajo stock.")
            ->line("Stock actual: {$this->producto->stock_actual} {$this->producto->unidad_medida}")
            ->line("Stock mínimo: {$this->producto->stock_minimo} {$this->producto->unidad_medida}")
            ->action('Ver Producto', url('/productos'))
            ->line('Por favor, considere realizar una compra para reponer el inventario.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'producto_id' => $this->producto->id,
            'producto_nombre' => $this->producto->nombre,
            'stock_actual' => $this->producto->stock_actual,
            'stock_minimo' => $this->producto->stock_minimo,
        ];
    }
}
