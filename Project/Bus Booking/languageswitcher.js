document.addEventListener('DOMContentLoaded', function() {
    const enBtn = document.getElementById('enBtn');
    const hiBtn = document.getElementById('hiBtn');

    // Define elements for each page
    const elements = {
        'login': {
            loginTitle: document.getElementById('loginTitle'),
            usernameLabel: document.getElementById('usernameLabel'),
            passwordLabel: document.getElementById('passwordLabel'),
            loginButton: document.getElementById('loginButton'),
            forgotPassword: document.getElementById('forgotPassword'),
            registerPrompt: document.getElementById('registerPrompt'),
            loginLink: document.getElementById('loginLink'),
            signUpLink: document.getElementById('signUpLink'),
            registerLink: document.getElementById('registerLink')
        },
        'home': {
            homeLink: document.getElementById('homeLink'),
            heroTitle: document.getElementById('heroTitle'),
            heroDescription: document.getElementById('heroDescription'),
            bookNow: document.getElementById('bookNow'),
            featuresTitle: document.getElementById('featuresTitle'),
            feature1Title: document.getElementById('feature1Title'),
            feature1Description: document.getElementById('feature1Description'),
            feature2Title: document.getElementById('feature2Title'),
            feature2Description: document.getElementById('feature2Description'),
            feature3Title: document.getElementById('feature3Title'),
            feature3Description: document.getElementById('feature3Description')
        },
        'register': {
            registerTitle: document.getElementById('registerTitle'),
            usernameLabel: document.getElementById('usernameLabel'),
            lastnameLabel: document.getElementById('lastnameLabel'),
            emailLabel: document.getElementById('emailLabel'),
            passwordLabel: document.getElementById('passwordLabel'),
            registerButton: document.getElementById('registerButton')
        },
        'about': {
            welcomeMessage: document.getElementById('welcomeMessage'),
            homeTitle: document.getElementById('homeTitle'),
            aboutLink: document.getElementById('aboutLink'),
            contactLink: document.getElementById('contactLink')
        }
    };

    // Determine current page
    const currentPage = window.location.pathname.split("/").pop().split(".")[0];
    console.log("Current page:", currentPage);

    // Load saved language on page load
    const savedLang = localStorage.getItem('selectedLang') || 'en';
    changeLanguage(savedLang);
    if (currentPage === 'login') {
        showOptions();
    }

    enBtn.addEventListener('click', function() {
        changeLanguage('en');
        localStorage.setItem('selectedLang', 'en');
        showOptions();
    });

    hiBtn.addEventListener('click', function() {
        changeLanguage('hi');
        localStorage.setItem('selectedLang', 'hi');
        showOptions();
    });

    function changeLanguage(lang) {
        fetch(`${lang}_${currentPage}.json`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log("Fetched data:", data);
                const pageElements = elements[currentPage];
                for (let key in pageElements) {
                    if (pageElements[key] && data[key]) pageElements[key].innerText = data[key];
                }
            })
            .catch(error => {
                console.error('There has been a problem with your fetch operation:', error);
            });
    }

    function showOptions() {
        const forgotPassword = document.getElementById('forgotPassword');
        const registerPrompt = document.getElementById('registerPrompt');
        const loginLink = document.getElementById('loginLink');
        const signUpLink = document.getElementById('signUpLink');
        forgotPassword.classList.remove('hidden');
        registerPrompt.classList.remove('hidden');
        loginLink.classList.remove('hidden');
        signUpLink.classList.remove('hidden');
    }
});
