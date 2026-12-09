@extends('layouts.customer')

@section('title', 'Wishlist')
@section('breadcrumb', 'Belanja')
@section('page_title', 'Wishlist')

@section('content')
    @if ($wishlists->isEmpty())
        <x-empty-state title="Wishlist masih kosong" text="Simpan produk favorit Anda agar mudah dipesan nanti." icon="♥">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Jelajahi Menu</a>
        </x-empty-state>
    @else
        <div class="grid grid-4">
            @foreach ($wishlists as $wishlist)
                @if ($wishlist->product)
                    <div>
                        <x-product-card :product="$wishlist->product" />
                        <form method="POST" action="{{ route('customer.wishlist.destroy', $wishlist->id) }}" style="margin-top:.4rem" data-confirm="Hapus dari wishlist?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm btn-block">Hapus dari Wishlist</button>
                        </form>
                    </div>
                @endif
            @endforeach
        </div>
        {{ $wishlists->links() }}
    @endif
@endsection
