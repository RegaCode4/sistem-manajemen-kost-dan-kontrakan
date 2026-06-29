import { useEffect, useRef, useState } from "react";
import gsap from "gsap";

export default function ElaraReveal() {
  const rootRef = useRef<HTMLDivElement>(null);
  const [counter, setCounter] = useState(0);

  useEffect(() => {
    // Substitute for CustomEase "hop" (0.85, 0, 0.15, 1)
    const hopEase = "expo.inOut";

    const ctx = gsap.context(() => {
      // Counter animation
      gsap.to({ val: 0 }, {
        val: 100,
        duration: 3,
        ease: "power2.out",
        delay: 0.5,
        onUpdate: function() {
          setCounter(Math.floor(this.targets()[0].val));
        }
      });

      // Overlay text cycle
      const overlayTextTl = gsap.timeline({ delay: 0.75 });
      overlayTextTl
        .to(".overlay-text", { y: "0rem", duration: 0.5, ease: "power2.out" })
        .to(".overlay-text", { y: "-2rem", duration: 0.5, ease: "power2.out", delay: 0.75 })
        .to(".overlay-text", { y: "-4rem", duration: 0.5, ease: "power2.out", delay: 0.75 })
        // stay there

      // Main reveal
      const revealTl = gsap.timeline({ delay: 0.5 });
      
      // 1. images fade in + rise
      revealTl.to(".hero-img-box", {
        y: 0,
        opacity: 1,
        stagger: 0.05,
        duration: 1,
        ease: hopEase
      })
      // 2. gap → 0.75vw + scale 0→1
      .to(".hero-images", {
        gap: "0.75vw",
        duration: 1,
        ease: hopEase
      }, "+=0.5")
      .to(".hero-img-box", {
        scale: 1,
        duration: 1,
        ease: hopEase
      }, "<")
      // 3. non-hero images clip away
      .to(".non-hero", {
        clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)",
        stagger: 0.1,
        duration: 0.8,
        ease: hopEase
      })
      // 4. hero-img scale → 2 (and adjust position if needed)
      .to(".hero-focus", {
        scale: 1.5,
        duration: 1,
        ease: hopEase
      }, "-=0.5")
      // Move the whole image container upwards so it sits clearly above the text
      .to(".hero-images", {
        y: "-25vh",
        duration: 1,
        ease: hopEase
      }, "<")
      // 5. hero-overlay clips away
      .to(".hero-overlay", {
        clipPath: "polygon(0% 100%, 100% 100%, 100% 100%, 0% 100%)",
        duration: 1,
        ease: hopEase
      }, "<")
      // 6. hero-header words slide up
      .to(".hero-header-word", {
        y: 0,
        stagger: 0.1,
        duration: 1,
        ease: "power4.out"
      }, "-=0.5")

    }, rootRef);

    return () => ctx.revert();
  }, []);

  const titleWords = ["Hunian", "Pilihan", "Utama"];
  const images = [
    "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?q=80&w=600&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1502672260266-1c1de24244ce?q=80&w=600&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1510798831971-661eb04b3739?q=80&w=800&auto=format&fit=crop", // Hero
    "https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop",
    "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?q=80&w=600&auto=format&fit=crop",
  ];

  return (
    <section ref={rootRef} className="relative w-full h-[100svh] overflow-hidden isolate">
      {/* Background under overlay */}
      <div className="absolute inset-0 z-[-2] bg-neutral-100 flex flex-col justify-end">
      </div>

      <div className="hero-header absolute bottom-4 md:bottom-8 w-full z-[10] px-4 pointer-events-none text-neutral-900">
        <h1 className="uppercase text-center font-bold text-[14vw] md:text-[9vw] leading-none tracking-tighter">
          {titleWords.map((word, i) => (
            <span key={i} className="inline-block overflow-hidden relative mr-3 md:mr-8 last:mr-0">
              <span className="hero-header-word inline-block transform translate-y-full will-change-transform">
                {word}
              </span>
            </span>
          ))}
        </h1>
      </div>

      <div className="hero-overlay absolute inset-0 w-full h-[100svh] bg-[#0f0f0f] z-0 origin-bottom flex items-center justify-center pointer-events-none" style={{ clipPath: "polygon(0% 0%, 100% 0%, 100% 100%, 0% 100%)" }}>
        
        {/* Top Left Text Cycler */}
        <div className="absolute top-6 left-6 md:top-8 md:left-8 h-8 overflow-hidden z-10 text-white font-sans text-xs md:text-xl font-medium tracking-wide">
          <div className="overlay-text flex flex-col transform translate-y-8 will-change-transform leading-8">
            <p className="h-8 m-0 flex items-center">Nyaman</p>
            <p className="h-8 m-0 flex items-center">Kost Eksklusif</p>
            <p className="h-8 m-0 flex items-center">Selamat Datang</p>
          </div>
        </div>

        {/* Top Right Counter */}
        <div className="absolute top-6 right-6 md:top-8 md:right-8 z-10 text-white font-sans font-medium text-xs md:text-xl flex items-center h-8">
          {counter}%
        </div>

      </div>

      {/* Floating images z-index above overlay but clipped with it */}
      <div className="hero-images absolute top-1/2 left-0 w-full -translate-y-1/2 flex justify-center gap-[4vw] md:gap-[10vw] z-[2] pointer-events-none">
        {images.map((src, i) => {
          const isHero = i === 2;
          return (
            <div 
              key={i} 
              className={`hero-img-box w-[35vw] sm:w-[25vw] md:w-[15vw] aspect-[5/7] transform translate-y-1/2 scale-50 opacity-0 will-change-transform ${isHero ? 'hero-focus' : 'non-hero'}`}
            >
              <img src={src} alt="Kostku Showcase" className="w-full h-full object-cover rounded-md shadow-2xl" />
            </div>
          );
        })}
      </div>
    </section>
  );
}
