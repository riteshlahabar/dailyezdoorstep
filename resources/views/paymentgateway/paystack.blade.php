<form method="POST" action="{{ route('paystackSubmit') }}" accept-charset="UTF-8" class="form-horizontal d-none" role="form">
                                                            

<input type="hidden" name="metadata" value="pwn123" >
                                                            

<input type="hidden" name="email" value="pawanrajput2909@gmail.com">
<?php
$orderId = rand(0000,9999);
?>                       
<input type="hidden" name="orderID" value="{{ $orderId }}">
 
<input type="text" name="amount" placeholder="Enter amount" required>
                                                            
<input type="hidden" name="currency" value="NGN">
                                                            
<input type="hidden" name="reference" value="{{ Paystack::genTranxRef() }}"> 
{{ csrf_field() }} 
                                                            
                                                                       
 <button class="btn btn-success btn-lg btn-block" type="submit" value="Pay Now!">
                    
<i class="fa fa-plus-circle fa-lg"></i> Pay Now!</button>        
</form>