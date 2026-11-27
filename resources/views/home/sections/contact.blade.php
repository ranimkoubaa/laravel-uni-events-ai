<!-- Contact Section Begin -->
<section class="contact-section spad" id="contact">
    <div class="container">
        <div class="row">

            <!-- Informations IIT -->
            <div class="col-lg-6">
                <div class="section-title">
                    <h2>Contact IIT</h2>
                    <p>Une question sur nos événements ?</p>
                </div>

                <div class="cs-text">

                    <div class="ct-address">
                        <span>Adresse :</span>
                        <p>
                            {{ config('iit.institute') }}<br />
                            {{ config('iit.address') }}

                        </p>
                    </div>

                    <ul>
                        <li>
                            <span>Téléphone :</span>
                            <a href="tel:{{ str_replace(' ', '', config('iit.phone')) }}">{{ config('iit.phone') }}</a>
                        </li>

                        <li>
                            <span>Email :</span>
                            <a href="mailto:{{ config('iit.email') }}">{{ config('iit.email') }}</a>
                        </li>
                    </ul>

                    <div class="ct-links">
                        <span>Site Web :</span>
                        <p>
                            <a href="{{ config('iit.website') }}" target="_blank" rel="noopener">
                                {{ config('iit.website') }}

                            </a>
                        </p>
                    </div>

                    <a href="{{ route('contact') }}" class="primary-btn" style="margin-top:20px;">
                        Nous écrire
                    </a>

                </div>
            </div>

            <!-- Localisation IIT -->
            <div class="col-lg-6">
                <div class="cs-map">
                    <iframe
                        src="https://www.google.com/maps?q=Institut%20International%20de%20Technologie%20Sfax%20Tunisia&output=embed"
                        height="400"
                        style="border:0; width:100%;"
                        allowfullscreen=""
                        loading="lazy"
                        title="Localisation de l'IIT Sfax">
                    </iframe>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Contact Section End -->
