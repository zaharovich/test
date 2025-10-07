document.addEventListener('DOMContentLoaded', function() {
    const popupBanner = document.getElementById('popup-banner');
    
    if (!popupBanner) {
        return;
    }
    
    const popupClose = document.getElementById('popup-close');
    const popupOverlay = document.querySelector('.popup-overlay');
    
    const triggerType = popupBanner.dataset.triggerType || 'both';
    const scrollPercentage = parseInt(popupBanner.dataset.scrollPercentage) || 30;
    const delayTime = parseInt(popupBanner.dataset.delayTime) || 15;
    const showOnce = popupBanner.dataset.showOnce || 'session';
    
    const storageKey = getStorageKey(showOnce);
    const popupShown = getStorageValue(storageKey);
    
    if (popupShown === 'true') {
        return;
    }
    
    let popupTriggered = false;
    let pageLoaded = false;
    
    setTimeout(() => {
        pageLoaded = true;
    }, 1000);
    
    function getStorageKey(showOnce) {
        const today = new Date().toDateString();
        const weekStart = new Date(Date.now() - (new Date().getDay() * 24 * 60 * 60 * 1000)).toDateString();
        
        switch (showOnce) {
            case 'session':
                return 'popupBannerShown';
            case 'day':
                return `popupBannerShown_${today}`;
            case 'week':
                return `popupBannerShown_${weekStart}`;
            case 'never':
                return 'popupBannerShown_never';
            default:
                return 'popupBannerShown';
        }
    }
    
    function getStorageValue(key) {
        if (key.includes('never')) {
            return localStorage.getItem(key);
        } else if (key.includes('_')) {
            return localStorage.getItem(key);
        } else {
            return sessionStorage.getItem(key);
        }
    }
    
    function setStorageValue(key, value) {
        if (key.includes('never')) {
            localStorage.setItem(key, value);
        } else if (key.includes('_')) {
            localStorage.setItem(key, value);
        } else {
            sessionStorage.setItem(key, value);
        }
    }
    
    function checkScrollProgress() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const windowHeight = window.innerHeight;
        
        const documentHeight = document.documentElement.scrollHeight - windowHeight;
        const scrollProgress = (scrollTop / documentHeight) * 100;
        
        return scrollProgress >= scrollPercentage;
    }
    
    let timeTimer = null;
    let scrollTimeout = null;
    
    if (triggerType === 'time' || triggerType === 'both') {
        timeTimer = setTimeout(() => {
            if (!popupTriggered) {
                showPopup();
            }
        }, delayTime * 1000);
    }
    
    if (triggerType === 'scroll' || triggerType === 'both') {
        window.addEventListener('scroll', function() {
            if (popupTriggered) return;
            
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                if (pageLoaded && checkScrollProgress() && !popupTriggered) {
                    showPopup();
                }
            }, 200);
        });
    }
    
    function showPopup() {
        if (popupTriggered) return;
        
        popupTriggered = true;
        
        if (timeTimer) clearTimeout(timeTimer);
        if (scrollTimeout) clearTimeout(scrollTimeout);
        
        setStorageValue(storageKey, 'true');
        
        popupBanner.style.display = 'block';
        setTimeout(() => {
            popupBanner.classList.add('show');
        }, 10);
        
        document.body.style.overflow = 'hidden';
    }
    
    function hidePopup() {
        popupBanner.classList.remove('show');
        setTimeout(() => {
            popupBanner.style.display = 'none';
            document.body.style.overflow = '';
        }, 300);
    }

    popupClose.addEventListener('click', hidePopup);
    popupOverlay.addEventListener('click', hidePopup);
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && popupBanner.classList.contains('show')) {
            hidePopup();
        }
    });
});
