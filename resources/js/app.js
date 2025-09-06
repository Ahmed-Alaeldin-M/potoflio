import './bootstrap';
window.currentIndex  = 0;
window.certificates = [
            '1kgL8l8rBza4DToMFAPzfF10Q1XLXwVQ9' ,
            '1pfux6W6aAKAzMJO2RyK-b8x4Sl-A5s3p' ,
            '1mbvYty6aBatW5ckt4Z0kFKiOe6NNh3A1',
            '1M8rhwGB32Iq59IWnPja0ccwY0Qbnj2wz',
            '1l4RWB7huAkxNedtTuz5nh4fFEH3AeK-O',
            '1C5LHF48PMrzoT9SEOCtss75kBqZAgxKb',
            '1kz0q2p2_rP05p4wNkgvZYtRnAvhtkrY7',
            '1cdOYsA94Cswvrv66uhkdAKTU7Xf-fl32'
        ];
window.changePDF = function(direction) {
    window.currentIndex += direction;
    if (window.currentIndex < 0) window.currentIndex = window.certificates.length - 1;
    if (window.currentIndex >= window.certificates.length) window.currentIndex = 0;
console.log(window.currentIndex);
    document.getElementById('pdfViewer').src =
        `https://drive.google.com/file/d/${window.certificates[window.currentIndex]}/preview`;
};
