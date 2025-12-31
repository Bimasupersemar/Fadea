@extends('backend.layout.main')
@section('main')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Pengaturan Sistem</h1>
        <p class="text-gray-600">Kelola konfigurasi toko dan preferensi sistem</p>
    </div>

    <!-- Tabs Navigation -->
    <div class="bg-white rounded-xl shadow border border-gray-100 mb-6">
        <div class="flex overflow-x-auto">
            <button class="tab-btn active px-6 py-4 border-b-2 border-purple-600 text-purple-600 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="general">
                <i class="fas fa-cog mr-2"></i>Umum
            </button>
            <button class="tab-btn px-6 py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="payment">
                <i class="fas fa-credit-card mr-2"></i>Pembayaran
            </button>
            <button class="tab-btn px-6 py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="notifications">
                <i class="fas fa-bell mr-2"></i>Notifikasi
            </button>
            <button class="tab-btn px-6 py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="products">
                <i class="fas fa-box mr-2"></i>Produk
            </button>
            <button class="tab-btn px-6 py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="shipping">
                <i class="fas fa-shipping-fast mr-2"></i>Pengiriman
            </button>
            <button class="tab-btn px-6 py-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm whitespace-nowrap transition-all duration-300 hover:bg-gray-50" data-tab="system">
                <i class="fas fa-server mr-2"></i>Sistem
            </button>
        </div>
    </div>

    <!-- Success Message -->
    <div id="success-message" class="hidden fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300">
        <div class="flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>Pengaturan berhasil disimpan!</span>
        </div>
    </div>

    <!-- Tab Contents -->
    <div class="space-y-6">
        <!-- General Settings Tab -->
        <div id="general-tab" class="tab-content active">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Settings -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Informasi Toko</h2>
                            <p class="text-gray-600 text-sm">Informasi dasar toko dan identitas</p>
                        </div>
                        <div class="p-6">
                            <form id="general-form" class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Toko *</label>
                                        <input type="text" name="store_name" value="Fadea Apps Store" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Toko *</label>
                                        <input type="email" name="store_email" value="admin@fadeaapps.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Toko</label>
                                    <textarea name="store_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">Toko digital terpercaya untuk berbagai kebutuhan software dan layanan digital premium dengan garansi resmi.</textarea>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                                        <input type="tel" name="store_phone" value="+6281234567890" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                        <input type="text" name="store_address" value="Jakarta, Indonesia" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
                                        <input type="url" name="store_website" value="https://fadeaapps.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Mata Uang Default</label>
                                        <select name="store_currency" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                            <option value="IDR" selected>Rupiah (IDR)</option>
                                            <option value="USD">US Dollar (USD)</option>
                                            <option value="EUR">Euro (EUR)</option>
                                        </select>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Media & Social -->
                <div class="space-y-6">
                    <!-- Logo Upload -->
                    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Logo Toko</h2>
                        </div>
                        <div class="p-6">
                            <div class="text-center">
                                <div class="mx-auto w-24 h-24 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center text-white mb-4 shadow-lg">
                                    <i class="fas fa-store text-2xl"></i>
                                </div>
                                <input type="file" id="logo-upload" class="hidden" accept="image/*">
                                <button type="button" onclick="document.getElementById('logo-upload').click()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors w-full">
                                    <i class="fas fa-upload mr-2"></i>Unggah Logo
                                </button>
                                <p class="text-xs text-gray-500 mt-2">PNG, JPG max. 2MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Media Sosial</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-500 rounded flex items-center justify-center">
                                    <i class="fab fa-facebook-f text-white text-xs"></i>
                                </div>
                                <input type="text" placeholder="Facebook URL" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm">
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-pink-500 rounded flex items-center justify-center">
                                    <i class="fab fa-instagram text-white text-xs"></i>
                                </div>
                                <input type="text" placeholder="Instagram URL" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm">
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-400 rounded flex items-center justify-center">
                                    <i class="fab fa-twitter text-white text-xs"></i>
                                </div>
                                <input type="text" placeholder="Twitter URL" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" onclick="saveSettings('general')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan Umum
                </button>
            </div>
        </div>

        <!-- Payment Settings Tab -->
        <div id="payment-tab" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-800">Metode Pembayaran</h2>
                    <p class="text-gray-600 text-sm">Kelola metode pembayaran yang tersedia untuk customer</p>
                </div>
                <div class="p-6">
                    <form id="payment-form" class="space-y-6">
                        <!-- Bank Transfer -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-purple-300 transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-university text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800 text-lg">Transfer Bank</h3>
                                        <p class="text-gray-600 text-sm">Pembayaran via transfer bank manual</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="bank_transfer_enabled" checked class="sr-only peer">
                                    <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>
                            
                            <div id="bank-details" class="space-y-4 mt-6">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                                        <select name="bank_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                                            <option value="BCA" selected>BCA</option>
                                            <option value="BRI">BRI</option>
                                            <option value="BNI">BNI</option>
                                            <option value="Mandiri">Mandiri</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Rekening</label>
                                        <input type="text" name="bank_account" value="1234567890" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik</label>
                                        <input type="text" name="bank_holder" value="Fadea Apps Store" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Instruksi Transfer</label>
                                    <textarea name="bank_instructions" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">Transfer ke rekening di atas dan konfirmasi via WhatsApp</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- E-Wallet -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-purple-300 transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-wallet text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800 text-lg">E-Wallet</h3>
                                        <p class="text-gray-600 text-sm">Pembayaran via dompet digital</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="ewallet_enabled" class="sr-only peer">
                                    <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>
                            
                            <div id="ewallet-details" class="hidden space-y-4 mt-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-3">
                                        <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                            <input type="checkbox" id="gopay" name="ewallet_gopay" class="rounded text-purple-600 focus:ring-purple-500">
                                            <label for="gopay" class="flex items-center space-x-2 flex-1">
                                                <div class="w-8 h-8 bg-blue-500 rounded flex items-center justify-center">
                                                    <span class="text-white font-bold text-xs">G</span>
                                                </div>
                                                <span class="font-medium text-gray-700">GoPay</span>
                                            </label>
                                        </div>
                                        <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                            <input type="checkbox" id="ovo" name="ewallet_ovo" class="rounded text-purple-600 focus:ring-purple-500">
                                            <label for="ovo" class="flex items-center space-x-2 flex-1">
                                                <div class="w-8 h-8 bg-purple-500 rounded flex items-center justify-center">
                                                    <span class="text-white font-bold text-xs">O</span>
                                                </div>
                                                <span class="font-medium text-gray-700">OVO</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                            <input type="checkbox" id="dana" name="ewallet_dana" class="rounded text-purple-600 focus:ring-purple-500">
                                            <label for="dana" class="flex items-center space-x-2 flex-1">
                                                <div class="w-8 h-8 bg-blue-400 rounded flex items-center justify-center">
                                                    <span class="text-white font-bold text-xs">D</span>
                                                </div>
                                                <span class="font-medium text-gray-700">DANA</span>
                                            </label>
                                        </div>
                                        <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                            <input type="checkbox" id="shopeepay" name="ewallet_shopeepay" class="rounded text-purple-600 focus:ring-purple-500">
                                            <label for="shopeepay" class="flex items-center space-x-2 flex-1">
                                                <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center">
                                                    <span class="text-white font-bold text-xs">S</span>
                                                </div>
                                                <span class="font-medium text-gray-700">ShopeePay</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Gateway -->
                        <div class="border border-gray-200 rounded-lg p-6 hover:border-purple-300 transition-all duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-credit-card text-purple-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800 text-lg">Payment Gateway</h3>
                                        <p class="text-gray-600 text-sm">Pembayaran otomatis via gateway</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="gateway_enabled" class="sr-only peer">
                                    <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>
                            
                            <div id="gateway-details" class="hidden space-y-4 mt-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Gateway</label>
                                        <select name="payment_gateway" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                                            <option value="midtrans">Midtrans</option>
                                            <option value="xendit">Xendit</option>
                                            <option value="ipaymu">iPaymu</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                                        <input type="password" name="gateway_api_key" placeholder="Masukkan API Key" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                                    </div>
                                </div>
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-start space-x-3">
                                        <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5"></i>
                                        <div>
                                            <p class="text-yellow-800 text-sm font-medium">Konfigurasi Payment Gateway</p>
                                            <p class="text-yellow-700 text-xs mt-1">Pastikan API key dan konfigurasi gateway sudah benar sebelum mengaktifkan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button type="button" onclick="saveSettings('payment')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications Settings Tab -->
        <div id="notifications-tab" class="tab-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Email Notifications -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800">Notifikasi Email</h2>
                        <p class="text-gray-600 text-sm">Pengaturan notifikasi via email</p>
                    </div>
                    <div class="p-6">
                        <form id="email-form" class="space-y-4">
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Notifikasi Email Aktif</h3>
                                    <p class="text-gray-600 text-sm">Aktifkan semua notifikasi email</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="email_enabled" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Pesanan Baru</h4>
                                        <p class="text-gray-600 text-xs">Notifikasi saat ada pesanan baru</p>
                                    </div>
                                    <input type="checkbox" name="email_new_order" checked class="rounded text-purple-600 focus:ring-purple-500">
                                </div>

                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Pembayaran Berhasil</h4>
                                        <p class="text-gray-600 text-xs">Notifikasi saat pembayaran berhasil</p>
                                    </div>
                                    <input type="checkbox" name="email_payment_success" checked class="rounded text-purple-600 focus:ring-purple-500">
                                </div>

                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Pengiriman Produk</h4>
                                        <p class="text-gray-600 text-xs">Notifikasi saat produk dikirim</p>
                                    </div>
                                    <input type="checkbox" name="email_product_shipped" checked class="rounded text-purple-600 focus:ring-purple-500">
                                </div>

                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Stok Menipis</h4>
                                        <p class="text-gray-600 text-xs">Notifikasi saat stok produk menipis</p>
                                    </div>
                                    <input type="checkbox" name="email_low_stock" class="rounded text-purple-600 focus:ring-purple-500">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- System Notifications -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800">Notifikasi Sistem</h2>
                        <p class="text-gray-600 text-sm">Pengaturan notifikasi internal</p>
                    </div>
                    <div class="p-6">
                        <form id="system-notif-form" class="space-y-4">
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Notifikasi Dashboard</h3>
                                    <p class="text-gray-600 text-sm">Tampilkan notifikasi di dashboard</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="dashboard_notifications" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Sound Alert</h4>
                                        <p class="text-gray-600 text-xs">Putar suara untuk notifikasi baru</p>
                                    </div>
                                    <input type="checkbox" name="sound_alerts" class="rounded text-purple-600 focus:ring-purple-500">
                                </div>

                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Browser Notifications</h4>
                                        <p class="text-gray-600 text-xs">Tampilkan notifikasi browser</p>
                                    </div>
                                    <input type="checkbox" name="browser_notifications" class="rounded text-purple-600 focus:ring-purple-500">
                                </div>

                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Laporan Harian</h4>
                                        <p class="text-gray-600 text-xs">Kirim laporan harian via email</p>
                                    </div>
                                    <input type="checkbox" name="daily_reports" checked class="rounded text-purple-600 focus:ring-purple-500">
                                </div>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                                <div class="flex items-start space-x-3">
                                    <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                                    <div>
                                        <p class="text-blue-800 text-sm font-medium">Pengaturan Notifikasi</p>
                                        <p class="text-blue-700 text-xs mt-1">Notifikasi akan dikirim sesuai preferensi yang dipilih.</p>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" onclick="saveSettings('notifications')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan Notifikasi
                </button>
            </div>
        </div>

        <!-- Products Settings Tab -->
        <div id="products-tab" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-800">Pengaturan Produk</h2>
                    <p class="text-gray-600 text-sm">Konfigurasi terkait manajemen produk dan inventori</p>
                </div>
                <div class="p-6">
                    <form id="products-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Stok Minimum Alert *</label>
                                <input type="number" name="low_stock_threshold" value="10" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300" required>
                                <p class="text-xs text-gray-500 mt-1">Notifikasi akan muncul saat stok ≤ nilai ini</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Default</label>
                                <select name="default_category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    <option value="ai-tools">AI Tools</option>
                                    <option value="design-tools" selected>Design Tools</option>
                                    <option value="streaming">Streaming Services</option>
                                    <option value="productivity">Productivity</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Default Produk Baru</label>
                                <select name="default_product_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    <option value="active" selected>Aktif</option>
                                    <option value="draft">Draft</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Auto Numbering Produk</label>
                                <select name="auto_product_numbering" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    <option value="enabled" selected>Aktif</option>
                                    <option value="disabled">Nonaktif</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Generate kode produk otomatis</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Pengaturan Diskon & Harga</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Diskon Global</h4>
                                        <p class="text-gray-600 text-sm">Aktifkan diskon untuk semua produk</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="global_discount_enabled" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Auto-archive Produk Habis</h4>
                                        <p class="text-gray-600 text-sm">Otomatis arsip produk yang stoknya habis</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="auto_archive_out_of_stock" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Tampilkan Stok Real-time</h4>
                                        <p class="text-gray-600 text-sm">Tampilkan jumlah stok aktual ke customer</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="show_real_time_stock" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Pengaturan Gambar Produk</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran Maksimal Gambar (MB)</label>
                                    <input type="number" name="max_image_size" value="2" min="1" max="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Format Gambar yang Diizinkan</label>
                                    <select name="allowed_image_formats" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300" multiple>
                                        <option value="jpg" selected>JPG</option>
                                        <option value="png" selected>PNG</option>
                                        <option value="webp">WebP</option>
                                        <option value="gif">GIF</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Tahan Ctrl untuk multiple selection</p>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button type="button" onclick="saveSettings('products')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Settings Tab -->
        <div id="shipping-tab" class="tab-content hidden">
            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-800">Pengaturan Pengiriman</h2>
                    <p class="text-gray-600 text-sm">Kelola metode dan biaya pengiriman</p>
                </div>
                <div class="p-6">
                    <form id="shipping-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pengiriman Default</label>
                                <select name="default_shipping_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                    <option value="email" selected>Email (Digital Product)</option>
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="telegram">Telegram</option>
                                    <option value="other">Manual Delivery</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Proses (Jam)</label>
                                <input type="number" name="processing_time" value="1" min="0" max="24" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                <p class="text-xs text-gray-500 mt-1">Waktu dari pembayaran sampai pengiriman</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Template Pesan Pengiriman</h3>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Template WhatsApp</label>
                                <textarea name="whatsapp_template" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">Halo {customer_name}, terima kasih telah berbelanja di Fadea Apps Store!

Berikut detail pesanan Anda:
📦 Produk: {product_name}
💰 Total: {total_amount}
📆 Tanggal: {order_date}

Untuk pengiriman produk, silakan hubungi kami di nomor ini.

Terima kasih! 😊</textarea>
                                <p class="text-xs text-gray-500 mt-1">Gunakan {variable} untuk data dinamis</p>
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4">Auto-Response</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Auto-Response Pembayaran</h4>
                                        <p class="text-gray-600 text-sm">Kirim pesan otomatis setelah pembayaran</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="auto_response_payment" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:border-purple-300 transition-all duration-300">
                                    <div>
                                        <h4 class="font-medium text-gray-800">Auto-Response Pengiriman</h4>
                                        <p class="text-gray-600 text-sm">Kirim pesan otomatis setelah pengiriman</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="auto_response_shipping" checked class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button type="button" onclick="saveSettings('shipping')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                            <i class="fas fa-save mr-2"></i>Simpan Pengaturan Pengiriman
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Settings Tab -->
        <div id="system-tab" class="tab-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- System Configuration -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800">Konfigurasi Sistem</h2>
                        <p class="text-gray-600 text-sm">Pengaturan teknis sistem</p>
                    </div>
                    <div class="p-6">
                        <form id="system-form" class="space-y-6">
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Zona Waktu</label>
                                    <select name="timezone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                        <option value="Asia/Jakarta" selected>Asia/Jakarta (WIB)</option>
                                        <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                                        <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bahasa</label>
                                    <select name="language" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                        <option value="id" selected>Indonesia</option>
                                        <option value="en">English</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Format Tanggal</label>
                                    <select name="date_format" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent transition-all duration-300">
                                        <option value="DD/MM/YYYY" selected>DD/MM/YYYY</option>
                                        <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                                        <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Maintenance & Security -->
                <div class="space-y-6">
                    <!-- Maintenance Mode -->
                    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Mode Pemeliharaan</h2>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Aktifkan Maintenance Mode</h3>
                                    <p class="text-gray-600 text-sm">Situs akan ditutup sementara untuk pemeliharaan</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="maintenance_mode" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <div class="flex items-start space-x-3">
                                    <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5"></i>
                                    <div>
                                        <p class="text-yellow-800 text-sm font-medium">Peringatan Maintenance Mode</p>
                                        <p class="text-yellow-700 text-xs mt-1">Situs akan tidak dapat diakses oleh customer saat mode ini aktif.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Settings -->
                    <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h2 class="text-lg font-bold text-gray-800">Keamanan</h2>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Two-Factor Authentication</h3>
                                    <p class="text-gray-600 text-sm">Tambah keamanan untuk login admin</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="two_factor_auth" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-800">Auto Logout</h3>
                                    <p class="text-gray-600 text-sm">Otomatis logout setelah tidak aktif</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="auto_logout" checked class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600 transition-all duration-300"></div>
                                </label>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-start space-x-3">
                                    <i class="fas fa-shield-alt text-blue-500 mt-0.5"></i>
                                    <div>
                                        <p class="text-blue-800 text-sm font-medium">Keamanan Sistem</p>
                                        <p class="text-blue-700 text-xs mt-1">Pastikan semua pengaturan keamanan sudah sesuai.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white rounded-xl shadow border border-red-200 overflow-hidden">
                <div class="p-6 border-b border-red-200 bg-red-50">
                    <h2 class="text-lg font-bold text-red-800">Zona Berbahaya</h2>
                    <p class="text-red-600 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-800">Reset Semua Data</h3>
                                <p class="text-gray-600 text-sm">Hapus semua data produk, pesanan, dan customer</p>
                            </div>
                            <button type="button" onclick="showResetConfirm()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Reset Data
                            </button>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-semibold text-gray-800">Hapus Semua Pengaturan</h3>
                                <p class="text-gray-600 text-sm">Kembalikan pengaturan ke default</p>
                            </div>
                            <button type="button" onclick="showSettingsResetConfirm()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Reset Pengaturan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" onclick="saveSettings('system')" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan Sistem
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reset Confirmation Modal -->
<div id="reset-modal" class="modal hidden">
    <div class="modal-content" style="max-width: 400px;">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            
            <h3 class="text-lg font-bold text-gray-800 text-center mb-2">Konfirmasi Reset Data</h3>
            <p class="text-gray-600 text-center mb-6" id="reset-message">
                Apakah Anda yakin ingin mereset semua data? Tindakan ini tidak dapat dibatalkan.
            </p>
            
            <div class="flex justify-center space-x-3">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2 text-gray-600 hover:text-gray-800">Batal</button>
                <button type="button" id="confirm-reset" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    Ya, Reset Data
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-btn {
        transition: all 0.3s ease;
        position: relative;
    }
    
    .tab-btn.active {
        color: #7c3aed;
        border-bottom-color: #7c3aed;
    }
    
    .tab-btn:hover:not(.active) {
        color: #374151;
        border-bottom-color: #d1d5db;
    }
    
    .tab-content {
        transition: all 0.3s ease;
    }
    
    .tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }
    
    .tab-content.hidden {
        display: none;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        backdrop-filter: blur(5px);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(0.9);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .modal.active .modal-content {
        transform: scale(1);
        opacity: 1;
    }
</style>

<script>
    // Tab Switching Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.getAttribute('data-tab');
                
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => {
                    content.classList.remove('active');
                    content.classList.add('hidden');
                });
                
                // Add active class to current button and content
                this.classList.add('active');
                const targetContent = document.getElementById(`${targetTab}-tab`);
                targetContent.classList.remove('hidden');
                targetContent.classList.add('active');
            });
        });
        
        // Initialize first tab as active
        const firstTab = document.querySelector('.tab-btn[data-tab="general"]');
        if (firstTab) {
            firstTab.click();
        }

        // Toggle functionality for payment methods
        const bankToggle = document.querySelector('input[name="bank_transfer_enabled"]');
        const ewalletToggle = document.querySelector('input[name="ewallet_enabled"]');
        const gatewayToggle = document.querySelector('input[name="gateway_enabled"]');

        bankToggle.addEventListener('change', function() {
            const bankDetails = document.getElementById('bank-details');
            if (this.checked) {
                bankDetails.style.display = 'block';
            } else {
                bankDetails.style.display = 'none';
            }
        });

        ewalletToggle.addEventListener('change', function() {
            const ewalletDetails = document.getElementById('ewallet-details');
            if (this.checked) {
                ewalletDetails.classList.remove('hidden');
            } else {
                ewalletDetails.classList.add('hidden');
            }
        });

        gatewayToggle.addEventListener('change', function() {
            const gatewayDetails = document.getElementById('gateway-details');
            if (this.checked) {
                gatewayDetails.classList.remove('hidden');
            } else {
                gatewayDetails.classList.add('hidden');
            }
        });
    });

    // Save Settings Function
    function saveSettings(tab) {
        // Show loading state
        const button = event.target;
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        button.disabled = true;

        // Simulate API call
        setTimeout(() => {
            // Show success message
            const successMessage = document.getElementById('success-message');
            successMessage.classList.remove('hidden');
            successMessage.classList.add('flex');
            
            // Hide success message after 3 seconds
            setTimeout(() => {
                successMessage.classList.add('hidden');
                successMessage.classList.remove('flex');
            }, 3000);

            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;

            console.log(`Settings for ${tab} tab saved successfully!`);
        }, 1500);
    }

    // Reset Modal Functions
    function showResetConfirm() {
        const modal = document.getElementById('reset-modal');
        const message = document.getElementById('reset-message');
        const confirmBtn = document.getElementById('confirm-reset');
        
        message.textContent = 'Apakah Anda yakin ingin mereset SEMUA data (produk, pesanan, customer)? Tindakan ini tidak dapat dibatalkan!';
        confirmBtn.onclick = function() {
            resetAllData();
        };
        
        modal.classList.add('active');
    }

    function showSettingsResetConfirm() {
        const modal = document.getElementById('reset-modal');
        const message = document.getElementById('reset-message');
        const confirmBtn = document.getElementById('confirm-reset');
        
        message.textContent = 'Apakah Anda yakin ingin mengembalikan semua pengaturan ke default? Tindakan ini tidak dapat dibatalkan!';
        confirmBtn.onclick = function() {
            resetSettings();
        };
        
        modal.classList.add('active');
    }

    function closeResetModal() {
        const modal = document.getElementById('reset-modal');
        modal.classList.remove('active');
    }

    function resetAllData() {
        // Simulate reset process
        console.log('Resetting all data...');
        closeResetModal();
        // Show success message or error handling here
    }

    function resetSettings() {
        // Simulate settings reset
        console.log('Resetting settings to default...');
        closeResetModal();
        // Show success message or error handling here
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('reset-modal');
        if (event.target === modal) {
            closeResetModal();
        }
    });
</script>
@endsection