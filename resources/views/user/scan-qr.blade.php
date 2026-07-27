@push('scripts')
<script>

const qrBox = document.getElementById("qr-box");
const status = document.getElementById("status");

function loadQR(){

    fetch("{{ route('user.qr.status') }}")
    .then(res => res.json())
    .then(data => {

        if(data.connected){

            qrBox.innerHTML = `
                <div class="alert alert-success">
                    WhatsApp berhasil terhubung
                </div>
            `;

        }else if(data.qr){

            qrBox.innerHTML = `
                <img src="${data.qr}" width="300">
            `;

        }

        status.innerHTML = data.message ?? "Menunggu QR...";

    });

}

loadQR();

setInterval(loadQR,2000);

</script>
@endpush