import { useRef, useEffect, useState } from "react";
import { motion, useAnimation, useMotionValue } from "motion/react";

export default function DragCarousel() {
  const [width, setWidth] = useState(0);
  const carouselRef = useRef<HTMLDivElement>(null);

  const slidesData = [
    { title: "Kamar Tipe A", category: "Premium", img: "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?q=80&w=600&auto=format&fit=crop" },
    { title: "Fasilitas Gym", category: "Fasilitas", img: "https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop" },
    { title: "Area Parkir Luas", category: "Fasilitas", img: "https://images.unsplash.com/photo-1590496793907-90c749001b34?q=80&w=600&auto=format&fit=crop" },
    { title: "Lounge Bersama", category: "Area Komunal", img: "https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=600&auto=format&fit=crop" },
    { title: "Kamar Tipe B", category: "Standar", img: "https://images.unsplash.com/photo-1502672260266-1c1de24244ce?q=80&w=600&auto=format&fit=crop" },
    { title: "Kolam Renang", category: "Fasilitas Premium", img: "https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?q=80&w=600&auto=format&fit=crop" },
    { title: "Kamar Mandi Dalam", category: "Standar", img: "https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?q=80&w=600&auto=format&fit=crop" },
    { title: "Area Jemur", category: "Fasilitas", img: "https://images.unsplash.com/photo-1522444195799-478538b28823?q=80&w=600&auto=format&fit=crop" },
    { title: "Kamar Tipe VIP", category: "Eksklusif", img: "https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop" },
  ];

  useEffect(() => {
    if (carouselRef.current) {
      // Calculate max drag distance
      setWidth(carouselRef.current.scrollWidth - carouselRef.current.offsetWidth);
    }
  }, []);

  return (
    <section className="py-24 bg-neutral-100 overflow-hidden relative">
      <div className="container mx-auto px-6 mb-12">
        <h2 className="text-sm font-bold uppercase tracking-widest text-neutral-500 mb-2">Eksplorasi</h2>
        <h3 className="text-4xl md:text-5xl font-serif text-neutral-900 leading-tight">
          Fasilitas &amp; <br /> Tipe Kamar
        </h3>
      </div>

      <motion.div 
        ref={carouselRef} 
        whileTap={{ cursor: "grabbing" }}
        className="cursor-grab overflow-hidden px-6"
      >
        <motion.div 
          drag="x" 
          dragConstraints={{ right: 0, left: -width }}
          dragElastic={0.15}
          dragTransition={{ bounceStiffness: 100, bounceDamping: 20 }}
          className="flex gap-6 md:gap-8 w-max"
        >
          {slidesData.map((slide, index) => (
            <motion.div 
              key={index} 
              className="relative w-[280px] md:w-[350px] lg:w-[450px] aspect-[4/5] rounded-3xl overflow-hidden shadow-xl group shrink-0"
              whileHover={{ scale: 1.02 }}
              transition={{ type: "spring", stiffness: 300, damping: 20 }}
            >
              {/* Background Image */}
              <img 
                src={slide.img} 
                alt={slide.title}
                loading="lazy"
                decoding="async"
                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 pointer-events-none" 
              />
              
              {/* Overlay Gradient */}
              <div className="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent pointer-events-none" />

              {/* Text Content */}
              <div className="absolute bottom-0 left-0 p-8 w-full pointer-events-none">
                <span className="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-white text-xs font-medium tracking-wide mb-3">
                  {slide.category}
                </span>
                <h4 className="text-2xl font-serif text-white">{slide.title}</h4>
              </div>
            </motion.div>
          ))}
        </motion.div>
      </motion.div>

      {/* Helper text */}
      <div className="mt-12 text-center flex items-center justify-center gap-2 text-neutral-400">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        <span className="text-sm font-medium uppercase tracking-widest">Tarik untuk Menggeser</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"><path d="m9 18 6-6-6-6"/></svg>
      </div>
    </section>
  );
}
