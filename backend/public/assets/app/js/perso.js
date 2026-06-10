$(document).ready(function () {
    const images = [
        "assets/app/images/banniere.jpg",
        "assets/app/images/jsfa.jpg",
        "assets/app/images/banniere.png",
        // "assets/app/images/banniere2.jpg",
    ];

    const $container = $(".slider-container");

    images.forEach((src, index) => {
        const $img = $("<img>")
            .attr("src", src)
            .addClass("slider-img");

        if (index === 0) {
            $img.addClass("active");
        }

        $container.append($img);
    });

    const $imgs = $container.find(".slider-img");
    let current = 0;
    const interval = 6000;

    setInterval(function () {
        $imgs.eq(current).removeClass("active");
        current = (current + 1) % $imgs.length;
        $imgs.eq(current).addClass("active");
    }, interval);

});
