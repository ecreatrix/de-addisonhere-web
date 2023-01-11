<footer class="footer mt-auto"><div class="container">
    <div class="row">
        <div class="brand">
            <a class="navbar-brand" href="/"><x-icon-logo-horizontal /></a>
        </div>
        <div class="links">
            <div class="row mt-md-0 mt-4">
                <div class="tutor">
                    <h4 class="title">Tutor</h4>
                    <div class="list">
                        <a href="/tutor">Become a Tutor</a>
                        <a href="/assessment">Assessment</a>
                        <a href="/earnings">Earnings</a>
                        <a href="/locations">Location</a>
                        <a href="/help">Help</a>
                    </div>
                </div>
                <div class="tutee">
                    <h4 class="title">Tutee</h4>
                    <div class="list">
                        <a href="/tutee">Find Your Tutor</a>
                        <a href="/profile">Profile</a>
                        <a href="/fees">Fees</a>
                        <a href="/locations">Location</a>
                        <a href="/help">Help</a>
                    </div>
                </div>
                <div class="general">
                    <h4 class="title">Addison<span class="text-white">Here</span></h4>
                    <div class="list">
                        <a href="/careers">Careers</a>
                        <a href="/about">About Us</a>
                        <a href="/contact">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <span class="copyright">&copy; {{ date('Y') }} {{ str_replace(' ', '', env('APP_NAME', '') ) }}</span>
    </div>
</div></footer>