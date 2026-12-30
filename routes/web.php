<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\BankAccountController as AdminBankAccountController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\BlockedDateController as AdminBlockedDateController;
use App\Http\Controllers\Admin\CapacityController as AdminCapacityController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomOrderController as AdminCustomOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeliveryAreaController as AdminDeliveryAreaController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductImageController as AdminProductImageController;
use App\Http\Controllers\Admin\ProductVariantController as AdminProductVariantController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CreditsController;
use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\CustomOrderController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\PaymentController as CustomerPaymentController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [CatalogController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/promo', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::get('/kredit-foto', [CreditsController::class, 'index'])->name('credits.index');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:register')->name('register.store');

    // Lupa password / atur ulang password
    Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    // Login khusus admin
    Route::get('/admin/masuk', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/masuk', [AdminAuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('admin.login.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'active'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Area Pelanggan
|--------------------------------------------------------------------------
*/

Route::prefix('akun')
    ->name('customer.')
    ->middleware(['auth', 'active', 'customer'])
    ->group(function () {
        Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/alamat', [AddressController::class, 'index'])->name('addresses.index');
        Route::post('/alamat', [AddressController::class, 'store'])->name('addresses.store');
        Route::put('/alamat/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/alamat/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
        Route::post('/alamat/{address}/utama', [AddressController::class, 'setDefault'])->name('addresses.default');

        Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
        Route::post('/keranjang', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/keranjang/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/keranjang/{item}', [CartController::class, 'remove'])->name('cart.remove');

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/pesanan', [CustomerOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/batal', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/pesanan/{order}/invoice', [CustomerOrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('/pesanan/{order}/pembayaran', [CustomerPaymentController::class, 'show'])->name('payments.show');
        Route::post('/pesanan/{order}/pembayaran', [CustomerPaymentController::class, 'upload'])
            ->middleware('throttle:uploads')
            ->name('payments.upload');
        Route::post('/pesanan/{order}/ulasan', [CustomerReviewController::class, 'store'])->name('orders.review');

        Route::get('/custom-order', [CustomOrderController::class, 'index'])->name('custom-orders.index');
        Route::get('/custom-order/baru', [CustomOrderController::class, 'create'])->name('custom-orders.create');
        Route::post('/custom-order', [CustomOrderController::class, 'store'])
            ->middleware('throttle:uploads')
            ->name('custom-orders.store');
        Route::get('/custom-order/{customOrder}', [CustomOrderController::class, 'show'])->name('custom-orders.show');
        Route::post('/custom-order/{customOrder}/respons', [CustomOrderController::class, 'respond'])->name('custom-orders.respond');
        Route::post('/custom-order/{customOrder}/konversi', [CustomOrderController::class, 'convert'])->name('custom-orders.convert');
        Route::post('/custom-order/{customOrder}/batal', [CustomOrderController::class, 'cancel'])->name('custom-orders.cancel');

        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

        Route::get('/notifikasi', [CustomerNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi/baca-semua', [CustomerNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifikasi/{notification}/baca', [CustomerNotificationController::class, 'markRead'])->name('notifications.read');
    });

/*
|--------------------------------------------------------------------------
| Berkas privat (bukti bayar & referensi custom order)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/berkas/pembayaran/{payment}', [PrivateFileController::class, 'paymentProof'])->name('files.payment');
    Route::get('/berkas/custom-order/{file}', [PrivateFileController::class, 'customOrderFile'])->name('files.custom-order');
});

/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/kategori/baru', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/kategori/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/produk/baru', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::post('/produk/{product}/varian', [AdminProductVariantController::class, 'store'])->name('products.variants.store');
        Route::put('/produk/{product}/varian/{variant}', [AdminProductVariantController::class, 'update'])->name('products.variants.update');
        Route::delete('/produk/{product}/varian/{variant}', [AdminProductVariantController::class, 'destroy'])->name('products.variants.destroy');

        Route::post('/produk/{product}/gambar', [AdminProductImageController::class, 'store'])->name('products.images.store');
        Route::delete('/produk/{product}/gambar/{image}', [AdminProductImageController::class, 'destroy'])->name('products.images.destroy');
        Route::post('/produk/{product}/gambar/{image}/utama', [AdminProductImageController::class, 'primary'])->name('products.images.primary');

        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/pesanan/{order}/batal', [AdminOrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/pembayaran/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::post('/pembayaran/{payment}/verifikasi', [AdminPaymentController::class, 'verify'])->name('payments.verify');
        Route::post('/pembayaran/{payment}/tolak', [AdminPaymentController::class, 'reject'])->name('payments.reject');
        Route::post('/pesanan/{order}/cod', [AdminPaymentController::class, 'codSettlement'])->name('orders.cod');

        Route::get('/kapasitas', [AdminCapacityController::class, 'index'])->name('capacities.index');
        Route::post('/kapasitas', [AdminCapacityController::class, 'store'])->name('capacities.store');
        Route::put('/kapasitas/{capacity}', [AdminCapacityController::class, 'update'])->name('capacities.update');
        Route::delete('/kapasitas/{capacity}', [AdminCapacityController::class, 'destroy'])->name('capacities.destroy');
        Route::post('/kapasitas/rekonsiliasi', [AdminCapacityController::class, 'recalculate'])->name('capacities.recalculate');

        Route::get('/tanggal-libur', [AdminBlockedDateController::class, 'index'])->name('blocked-dates.index');
        Route::post('/tanggal-libur', [AdminBlockedDateController::class, 'store'])->name('blocked-dates.store');
        Route::put('/tanggal-libur/{blockedDate}', [AdminBlockedDateController::class, 'update'])->name('blocked-dates.update');
        Route::delete('/tanggal-libur/{blockedDate}', [AdminBlockedDateController::class, 'destroy'])->name('blocked-dates.destroy');

        Route::get('/voucher', [AdminVoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/voucher', [AdminVoucherController::class, 'store'])->name('vouchers.store');
        Route::put('/voucher/{voucher}', [AdminVoucherController::class, 'update'])->name('vouchers.update');
        Route::delete('/voucher/{voucher}', [AdminVoucherController::class, 'destroy'])->name('vouchers.destroy');

        Route::get('/promo', [AdminPromotionController::class, 'index'])->name('promotions.index');
        Route::post('/promo', [AdminPromotionController::class, 'store'])->name('promotions.store');
        Route::put('/promo/{promotion}', [AdminPromotionController::class, 'update'])->name('promotions.update');
        Route::delete('/promo/{promotion}', [AdminPromotionController::class, 'destroy'])->name('promotions.destroy');

        Route::get('/banner', [AdminBannerController::class, 'index'])->name('banners.index');
        Route::post('/banner', [AdminBannerController::class, 'store'])->name('banners.store');
        Route::put('/banner/{banner}', [AdminBannerController::class, 'update'])->name('banners.update');
        Route::delete('/banner/{banner}', [AdminBannerController::class, 'destroy'])->name('banners.destroy');

        Route::get('/custom-order', [AdminCustomOrderController::class, 'index'])->name('custom-orders.index');
        Route::get('/custom-order/{customOrder}', [AdminCustomOrderController::class, 'show'])->name('custom-orders.show');
        Route::post('/custom-order/{customOrder}/penawaran', [AdminCustomOrderController::class, 'offer'])->name('custom-orders.offer');

        Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('/pelanggan/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');

        Route::get('/area-pengiriman', [AdminDeliveryAreaController::class, 'index'])->name('delivery-areas.index');
        Route::post('/area-pengiriman', [AdminDeliveryAreaController::class, 'store'])->name('delivery-areas.store');
        Route::put('/area-pengiriman/{deliveryArea}', [AdminDeliveryAreaController::class, 'update'])->name('delivery-areas.update');
        Route::delete('/area-pengiriman/{deliveryArea}', [AdminDeliveryAreaController::class, 'destroy'])->name('delivery-areas.destroy');

        Route::get('/rekening-bank', [AdminBankAccountController::class, 'index'])->name('bank-accounts.index');
        Route::post('/rekening-bank', [AdminBankAccountController::class, 'store'])->name('bank-accounts.store');
        Route::put('/rekening-bank/{bankAccount}', [AdminBankAccountController::class, 'update'])->name('bank-accounts.update');
        Route::delete('/rekening-bank/{bankAccount}', [AdminBankAccountController::class, 'destroy'])->name('bank-accounts.destroy');

        Route::get('/testimoni', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimoni', [AdminTestimonialController::class, 'store'])->name('testimonials.store');
        Route::put('/testimoni/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimoni/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');

        Route::get('/galeri', [AdminGalleryController::class, 'index'])->name('galleries.index');
        Route::post('/galeri', [AdminGalleryController::class, 'store'])->name('galleries.store');
        Route::put('/galeri/{gallery}', [AdminGalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galeri/{gallery}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');

        Route::get('/faq', [AdminFaqController::class, 'index'])->name('faqs.index');
        Route::post('/faq', [AdminFaqController::class, 'store'])->name('faqs.store');
        Route::put('/faq/{faq}', [AdminFaqController::class, 'update'])->name('faqs.update');
        Route::delete('/faq/{faq}', [AdminFaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/notifikasi', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifikasi/baca-semua', [AdminNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifikasi/kirim', [AdminNotificationController::class, 'broadcast'])->name('notifications.broadcast');
        Route::post('/notifikasi/{notification}/baca', [AdminNotificationController::class, 'markRead'])->name('notifications.read');

        Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [AdminReportController::class, 'export'])->name('reports.export');

        Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

        Route::get('/ulasan', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/ulasan/{review}/publikasi', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
        Route::delete('/ulasan/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    });
