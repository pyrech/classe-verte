// Loaded with "defer": the document is already parsed when this file runs

(() => {
    var counter = document.querySelector('.counter');
    if (!counter) {
        return;
    }

    var dn = counter.querySelector('.days .number');
    var du = counter.querySelector('.days .unit');
    var hn = counter.querySelector('.hours .number');
    var hu = counter.querySelector('.hours .unit');
    var mn = counter.querySelector('.minutes .number');
    var mu = counter.querySelector('.minutes .unit');
    var sn = counter.querySelector('.seconds .number');
    var su = counter.querySelector('.seconds .unit');

    if (!dn || !du || !hn || !hu || !mn || !mu || !sn || !su) {
        return;
    }

    var start = Number(counter.dataset.start);
    var a = function(c, s, p) {return c > 1 ? p : s;};
    var b = function() {
        var t = start - new Date().getTime() / 1000;
        var d = Math.floor( t / (60 * 60 * 24) );
        var h = Math.floor( (t / (60 * 60)) % 24 );
        var m = Math.floor( (t / 60) % 60 );
        var s = Math.floor( t % 60 );

        dn.innerHTML = d;
        du.innerHTML = a(d, 'jour', 'jours');
        hn.innerHTML = h;
        hu.innerHTML = a(h, 'heure', 'heures');
        mn.innerHTML = m;
        mu.innerHTML = a(m, 'minute', 'minutes');
        sn.innerHTML = s;
        su.innerHTML = a(s, 'seconde', 'secondes');
    };

    window.setInterval(b, 1000);
    b();
})();

if ('serviceWorker' in window.navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.getRegistrations().then( function(registrations) { for(let registration of registrations) {  registration.unregister(); } });
    });
}
