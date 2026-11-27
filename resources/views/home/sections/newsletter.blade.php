<!-- Newsletter Section Begin -->
<section class="newslatter-section">
    <div class="container">
        <div class="newslatter-inner set-bg"
            data-setbg="{{ asset('assets/img/newslatter-bg.jpg') }}">

            <div class="ni-text">
                <h3>La newsletter de l'IIT</h3>
                <p>
                    Recevez les actualités de l'IIT par e-mail.
                </p>
            </div>

            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="ni-form">
                @csrf

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Votre adresse e-mail"
                    aria-label="Votre adresse e-mail"
                    required
                >

                <button type="submit">S'abonner</button>
            </form>

        </div>
    </div>
</section>
<!-- Newsletter Section End -->
