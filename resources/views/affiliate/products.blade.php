@extends('adminlte::page')

@section('title', 'Bidhaa za Ku-Promote')

@section('meta')
    <meta name="description" content="Orodha ya bidhaa za ku-promote na picha">
@endsection

@section('content')
<div class="container-fluid py-3">

    {{-- Link ya Website Nzima (General Link) --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="font-weight-bold"><i class="fas fa-globe text-primary"></i> Link ya Website Nzima (General Link)</h5>
            <p class="text-muted small mb-2">Mtu akiingia kupitia link hii na kununua bidhaa yoyote, utapata komisheni.</p>
            <div class="input-group">
                <input type="text" class="form-control" id="generalLink" value="{{ url('/?ref=' . $referralCode) }}" readonly>
                <button class="btn btn-primary" onclick="copyToClipboard('generalLink')">
                    <i class="fas fa-copy"></i> Copy Link
                </button>
            </div>
        </div>
    </div>

    {{-- Search Bar kwa ajili ya Bidhaa --}}
    <form action="{{ route('affiliate.products') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Tafuta bidhaa kwa jina..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">
                <i class="fas fa-search"></i> Tafuta
            </button>
        </div>
    </form>

    {{-- Orodha ya Bidhaa zenye Picha --}}
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    
                    {{-- Sehemu ya Picha ya Bidhaa --}}
                    <div style="position: relative; overflow: hidden; height: 200px; background-color: #f8f9fa;">
                        @if($product->images && $product->images->isNotEmpty())
                            <img src="{{ Storage::url($product->images->first()->image) }}" 
                                 class="card-img-top w-100 h-100" 
                                 style="object-fit: cover;"
                                 alt="{{ $product->name }}" 
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        @elseif($product->image)
                            <img src="{{ Storage::url($product->image) }}" 
                                 class="card-img-top w-100 h-100" 
                                 style="object-fit: cover;"
                                 alt="{{ $product->name }}" 
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                 class="card-img-top w-100 h-100" 
                                 style="object-fit: cover;"
                                 alt="{{ $product->name }}">
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title font-weight-bold text-dark mb-1">{{ $product->name }}</h5>
                        <p class="card-text text-success font-weight-bold mb-3">Tsh {{ number_format($product->final_price) }}</p>
                        
                        @php
                            $productRefLink = route('products.show', $product->slug) . '?ref=' . $referralCode;
                            // Ujumbe maalum wa WhatsApp unaobeba jina, bei na link ya kipekee
                            $whatsappMessage = "🔥 *{$product->name}*\n💰 Bei: Tsh " . number_format($product->final_price) . "\n\nPata maelezo kamili na uagize hapa:\n" . $productRefLink;
                            $whatsappUrl = "https://api.whatsapp.com/send?text=" . urlencode($whatsappMessage);
                        @endphp

                        <div class="mt-auto">
                            <label class="small text-muted mb-1"><i class="fas fa-link"></i> Link ya Bidhaa Hii:</label>
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control" id="prodLink-{{ $product->id }}" value="{{ $productRefLink }}" readonly>
                                <button class="btn btn-outline-primary" onclick="copyToClipboard('prodLink-{{ $product->id }}')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>

                            {{-- Kitufe cha Kushiriki Moja kwa Moja WhatsApp --}}
                            @php $image = $product->images->first(); @endphp

                                <button type="button" class="btn btn-success btn-sm btn-block js-share"
                                        data-text="{{ $whatsappMessage }}"
                                        data-url="{{ $whatsappUrl }}"
                                        data-image="{{ $image ? asset('storage/' . $image->image) : '' }}">
                                    <i class="fab fa-whatsapp"></i> Shiriki WhatsApp moja kwa moja
                                </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Hakuna bidhaa zilizopatikana.</div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection

@section('js')
<script>
function copyToClipboard(elementId) {
    var copyText = document.getElementById(elementId);
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);
    alert("✅ Link ya bidhaa imekopiwa kikamilifu!");
}

const shareFiles = new Map();

document.querySelectorAll('.js-share').forEach(btn => {
    btn.addEventListener('click', async () => {
        const { text, url, image } = btn.dataset;
        const textOnly = () => location.href = url;

        if (!image || !navigator.canShare) return textOnly();

        try {
            if (!shareFiles.has(image)) {
                const res = await fetch(image);
                if (!res.ok) throw new Error('Picha haipatikani');
                const blob = await res.blob();
                const ext = blob.type.split('/')[1] || 'jpg';
                shareFiles.set(image, new File([blob], 'bidhaa.' + ext, { type: blob.type }));
            }

            const data = { files: [shareFiles.get(image)], text };
            if (!navigator.canShare(data)) return textOnly();

            await navigator.share(data);
        } catch (e) {
            if (e.name === 'AbortError') return;
            if (e.name === 'NotAllowedError') return alert('Bonyeza tena kutuma.');
            textOnly();
        }
    });
});
</script>
@endsection