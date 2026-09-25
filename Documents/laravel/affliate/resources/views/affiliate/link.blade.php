{{-- resources/views/affiliate/link.blade.php --}}
@extends('adminlte::page')

@section('title', 'Referral Link Yangu')

@section('content_header')
    <h1>Referral Link Yangu</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Link Yako ya Kurejea Wateja</h3>
            </div>
            <div class="card-body">
                <div class="input-group input-group-lg">
                    <input type="text" id="referralLink" 
                           class="form-control form-control-lg" 
                           value="{{ $referralLink }}" 
                           readonly>
                    <button class="btn btn-success btn-lg" onclick="copyToClipboard()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>

                <div class="mt-4">
                    <p class="text-muted">
                        Shiriki link hii ili upate commission wakati mtu anaponunua kupitia yako.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-share-alt text-6xl text-green-600 mb-4"></i>
                <h5 class="text-success">Pata Pesa kwa Kurejea Wengine</h5>
                <p class="text-muted">Kila mteja anayenunua kupitia link yako utapata commission.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function copyToClipboard() {
    var copyText = document.getElementById("referralLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    
    alert("✅ Referral Link imekopiwa! Unaweza kuishare sasa.");
}
</script>
@endsection