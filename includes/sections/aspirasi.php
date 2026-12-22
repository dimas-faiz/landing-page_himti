<section class="section" id="aspirasi">
    <div class="section-heading reveal">
        <span>SUARA MAHASISWA</span>
        <h2>Sampaikan Aspirasi</h2>
    </div>
    <div class="aspirasi-wrap">
        <div class="aspirasi-info reveal">
            <h3>Kami mendengarkan kamu.</h3>
            <p>Punya ide, kritik, atau saran untuk HIMTI? Jangan ragu untuk menyampaikannya.
                Setiap aspirasi akan kami baca dan pertimbangkan demi kemajuan bersama.</p>
            <span class="aspirasi-badge">
                <i class="fa-solid fa-shield-halved"></i>
                Dijamin anonim &amp; aman
            </span>
        </div>
        <form class="aspiration-form reveal" id="aspiration-form">
            <div class="form-row">
                <label>
                    Nama (opsional)
                    <input name="nama" maxlength="150" placeholder="Nama kamu">
                </label>
                <label>
                    Email (opsional)
                    <input name="email" type="email" maxlength="255" placeholder="email@example.com">
                </label>
            </div>
            <div class="form-row">
                <label>
                    Kategori
                    <select name="kategori" required>
                        <option value="">Pilih kategori</option>
                        <option>Saran</option>
                        <option>Kritik</option>
                        <option>Pertanyaan</option>
                        <option>Lainnya</option>
                    </select>
                </label>
                <label>
                    Subjek
                    <input name="subjek" required maxlength="200" placeholder="Subjek aspirasi">
                </label>
            </div>
            <label>
                Pesan
                <textarea name="pesan" required minlength="5" maxlength="5000"
                    placeholder="Tuliskan pesanmu di sini..."></textarea>
            </label>
            <button class="site-btn" type="submit">
                <i class="fa-solid fa-paper-plane"></i> Kirim Aspirasi
            </button>
            <p id="aspiration-result" aria-live="polite"></p>
        </form>
    </div>
</section>