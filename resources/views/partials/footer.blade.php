<footer class="footer">
    <div class="container">
        <div class="footer__top">
            <div class="footer__brand">
                <img src="{{ asset('img/logo-cream.png') }}" alt="tokcoffee" width="220" height="58" loading="lazy">
                <p>Nongki kalcer, kopinya wajib bener. Biji kopi asli Indonesia, langsung dari petani lokal.</p>
            </div>

            <div>
                <h4>Jelajah</h4>
                <ul>
                    <li><a href="{{ route('menu') }}">Menu</a></li>
                    <li><a href="{{ route('aboutus') }}">Cerita Kami</a></li>
                    <li><a href="{{ route('download') }}">Unduh App</a></li>
                    <li><a href="{{ route('contactus') }}">Kemitraan & Investor</a></li>
                </ul>
            </div>

            <div>
                <h4>Customer Center</h4>
                <address>
                    <span>Gedung Pixel Prime, Lantai 7, Ruang 707<br>Jl. Teknokratika No. 88, Cybernesia, Databytes, Digitalaya 12345</span>
                    <a href="tel:+6285177889900">0851-7788-9900 (WA &amp; Call)</a>
                    <a href="mailto:hellotokcoffee@gmail.com">hellotokcoffee@gmail.com</a>
                </address>
            </div>

            <div>
                <h4>Ikuti kami</h4>
                <ul>
                    <li><a href="https://www.instagram.com/hafidzfkrii/" target="_blank" rel="noopener">Instagram @tokcoffeeindonesia</a></li>
                    <li><a href="https://www.youtube.com/@m.hafidzhazimulfikri911" target="_blank" rel="noopener">YouTube</a></li>
                    <li><a href="https://x.com/fikriiee_" target="_blank" rel="noopener">Twitter / X</a></li>
                    <li><a href="https://www.linkedin.com/in/m-hafidz-hazimulfikri-bb5513344/" target="_blank" rel="noopener">LinkedIn</a></li>
                </ul>
                <p class="footer__complaint">
                    <strong>Emotional Support Complaints</strong>
                    Directorate of Unspoken Feelings and Mixed Signals, Ministry of Mutual Confusion &amp; Unclear Intentions.
                </p>
            </div>
        </div>

        <div class="footer__bottom">
            <span>&copy; {{ date('Y') }} TokCoffee. All rights reserved.</span>
            <nav aria-label="Legal">
                <a href="{{ url('/') }}">Syarat &amp; Ketentuan</a>
                <a href="{{ url('/') }}">Kebijakan Privasi</a>
            </nav>
        </div>
    </div>
    <div class="footer__giant" aria-hidden="true">tokcoffee</div>
</footer>
