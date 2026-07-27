@extends('layouts.app')

@section('content')

<div class="container">

    <h2>WhatsApp Gateway</h2>

    <div id="status">
        Loading...
    </div>

    <img id="qr" width="300">

</div>

<script>

async function loadQR(){

    const res = await fetch('/whatsapp/status');

    const data = await res.json();

    if(data.connected){

        document.getElementById('status').innerHTML =
            "<h3 style='color:green'>Connected</h3>";

        document.getElementById('qr').style.display = "none";

    }else{

        document.getElementById('status').innerHTML =
            "<h3 style='color:red'>Scan QR</h3>";

        document.getElementById('qr').style.display = "block";
        document.getElementById('qr').src = data.qr;

    }

}

loadQR();

setInterval(loadQR,2000);

</script>

@endsection