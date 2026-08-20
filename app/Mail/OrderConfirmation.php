<?php
namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $orderItems;
    public $shippingAddress;
    public $isAdmin;
    public $isCustomer;

    /**
     * @param  Order  $order
     * @param  bool|null  $isAdmin     // true for admin mail, null otherwise
     * @param  bool|null  $isCustomer  // true for customer mail, null otherwise
     */
    // public function __construct(Order $order, ?bool $isAdmin = null, ?bool $isCustomer = null)
    // {
    //     $this->order           = $order;
    //     $this->orderItems      = $order->items;
    //     $this->shippingAddress = json_decode($order->shipping_address);
    //     $this->isAdmin         = $isAdmin;
    //     $this->isCustomer      = $isCustomer;
    // }
    
    public function __construct(Order $order, bool $isAdmin = false, bool $isCustomer = false)
{
    $this->order = $order;
    $this->orderItems = $order->items;
    $this->shippingAddress = json_decode($order->shipping_address);
    $this->isAdmin = $isAdmin;
    $this->isCustomer = $isCustomer;
}

    public function build()
    {
        return $this
            ->subject('Your Order Confirmation – #' . $this->order->order_number)
            ->view('emails.order_confirmation')
            ->with([
                'order'      => $this->order,
                'items'      => $this->orderItems,
                'address'    => $this->shippingAddress,
                'isAdmin'    => $this->isAdmin,
                'isCustomer' => $this->isCustomer,
            ]);
    }
}
