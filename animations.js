gsap.from("h1", {

opacity:0,
y:100,
duration:1

});

gsap.from(".split-text", {
  y: 100,
  opacity: 0,
  duration: 1,
  ease: "power4.out"
});

gsap.from(".hero-title", {

y:120,
opacity:0,
duration:1.5,
ease:"power4.out"

});


gsap.from(".hero-text", {

y:50,
opacity:0,
delay:.4,
duration:1

});


gsap.from(".identity h2", {

scrollTrigger:".identity",
y:100,
opacity:0,
stagger:.2,
duration:1

});
document.querySelectorAll(".board-image img").forEach(img=>{

    img.addEventListener("mousemove",(e)=>{

        const rect=img.getBoundingClientRect();

        const x=e.clientX-rect.left;
        const y=e.clientY-rect.top;

        const rotateY=(x-rect.width/2)/18;
        const rotateX=(rect.height/2-y)/18;

        img.style.transform=
            `perspective(800px)
             rotateX(${rotateX}deg)
             rotateY(${rotateY}deg)
             scale(1.03)`;

    });

    img.addEventListener("mouseleave",()=>{

        img.style.transform=
        "perspective(800px) rotateX(0) rotateY(0) scale(1)";

    });

});