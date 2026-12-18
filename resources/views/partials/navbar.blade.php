<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/#home') }}">
            PORTOFOLIO<span class="brand-dot">.</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="{{ url('/#home') }}" class="nav-link" data-section="home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#about') }}" class="nav-link" data-section="about">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#education') }}" class="nav-link" data-section="education">
                        Education
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#skills') }}" class="nav-link" data-section="skills">
                        Skills
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#project') }}" class="nav-link" data-section="project">
                        Project
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ url('/#contact') }}" class="nav-link" data-section="contact">
                        Contact
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>