@extends('layouts.main')

@section('title', 'Kontak')

@section('content')
    <main>
        <section class="page-header header-contact">
            <div class="container">
                <h1 class="animate-up">Hubungi Kami</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 60px;">
                    <!-- Contact Info -->
                    <div>
                        <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Mari Berdiskusi</span>
                        <h2 style="font-size: 2.5rem; margin-top: 10px; margin-bottom: 30px;">Saluran Komunikasi</h2>
                        <p style="color: var(--text-light); margin-bottom: 40px;">Tim kami siap membantu menjawab pertanyaan Anda mengenai produk, layanan, atau peluang kemitraan.</p>
                        
                        <div style="margin-bottom: 30px;">
                            <div style="display: flex; gap: 20px; margin-bottom: 25px;">
                                <div style="width: 50px; height: 50px; background: var(--primary-light); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h5 style="margin-bottom: 5px;">Kantor Pusat</h5>
                                    <p style="font-size: 0.95rem; color: var(--text-light);">Menara Sudirman Lt. 25, Jl. Jend. Sudirman Kav. 60, Jakarta Pusat 12190, Indonesia</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 20px; margin-bottom: 25px;">
                                <div style="width: 50px; height: 50px; background: var(--primary-light); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h5 style="margin-bottom: 5px;">Telepon</h5>
                                    <p style="font-size: 0.95rem; color: var(--text-light);">+62 21 1234 5678 (Hunting)<br>+62 21 8765 4321 (Technical Support)</p>
                                </div>
                            </div>
                            <div style="display: flex; gap: 20px;">
                                <div style="width: 50px; height: 50px; background: var(--primary-light); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h5 style="margin-bottom: 5px;">Email</h5>
                                    <p style="font-size: 0.95rem; color: var(--text-light);">info@hexanusa.com<br>sales@hexanusa.com</p>
                                </div>
                            </div>
                        </div>

                        <div style="padding: 30px; background: var(--bg-light); border-radius: 15px;">
                            <h5 style="margin-bottom: 15px;">Jam Operasional</h5>
                            <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 5px;">Senin - Jumat: 09:00 - 18:00 WIB</p>
                            <p style="font-size: 0.9rem; color: var(--text-light);">Sabtu & Minggu: Libur</p>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div style="background: white; padding: 50px; border-radius: 20px; box-shadow: var(--shadow);">
                        <h3 style="margin-bottom: 30px;">Kirim Pesan Langsung</h3>
                        <form style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                            <div style="display: flex; flex-direction: column;">
                                <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">Nama Lengkap</label>
                                <input type="text" placeholder="Contoh: Budi Santoso" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                            </div>
                            <div style="display: flex; flex-direction: column;">
                                <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">Email Perusahaan</label>
                                <input type="email" placeholder="budi@perusahaan.com" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                            </div>
                            <div style="display: flex; flex-direction: column;">
                                <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">Nomor Telepon</label>
                                <input type="tel" placeholder="+62 812..." style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                            </div>
                            <div style="display: flex; flex-direction: column;">
                                <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">Subjek Layanan</label>
                                <select style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; background: white;">
                                    <option>Software Development</option>
                                    <option>Cyber Security</option>
                                    <option>Cloud Solutions</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div style="display: flex; flex-direction: column; grid-column: span 2;">
                                <label style="font-weight: 600; font-size: 0.9rem; margin-bottom: 8px;">Pesan Anda</label>
                                <textarea placeholder="Bagaimana kami bisa membantu bisnis Anda?" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; height: 150px; resize: vertical;"></textarea>
                            </div>
                            <div style="grid-column: span 2;">
                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px; font-size: 1.1rem;">Kirim Permintaan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section style="height: 450px; width: 100%; background: #eee; position: relative; overflow: hidden;">
            <!-- Placeholder for Google Map -->
            <div style="width: 100%; height: 100%; background-image: url('https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
                <div style="background: rgba(255,255,255,0.9); padding: 20px 40px; border-radius: 10px; box-shadow: var(--shadow); text-align: center;">
                    <i class="fas fa-map-marked-alt fa-3x" style="color: var(--primary-color); margin-bottom: 15px;"></i>
                    <h4>Lokasi Kami di Jakarta</h4>
                    <p style="font-size: 0.9rem; color: var(--text-light);">Menara Sudirman, Jakarta Pusat</p>
                    <a href="#" style="color: var(--primary-color); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Buka di Google Maps</a>
                </div>
            </div>
        </section>
    </main>
@endsection
