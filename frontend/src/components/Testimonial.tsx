import { useState } from "react";
import { ChevronLeft, ChevronRight, Quote } from "lucide-react";

export default function Testimonial() {
  const [currentIndex, setCurrentIndex] = useState(0);

  const testimonials = [
    {
      text: "Tinggal di unit KostKu sangat mementingkan ketenangan produktif saya. Desain ruangannya sangat bersih, sirkulasi udara optimal, serta ketersediaan smart-lock wifi berkecepatan 100 Mbps sangat menunjang aktivitas lembur WFH saya. Recommended bagi profesional muda.",
      name: "Bagus Wicaksono",
      role: "Senior Software Engineer, Tech Corp",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&auto=format&fit=crop",
    },
    {
      text: "Sebagai mahasiswi kedokteran yang seringkali pulang larut malam karena asistensi praktikum, aspek keamanan adalah segalanya. System Access Card di pagar utama gerbang KostKu membuat saya merasa sepenuhnya aman. Adminnya pun luar biasa tanggap dalam 24 jam.",
      name: "Rania Amanda",
      role: "Mahasiswi Fakultas Kedokteran, Universitas Indonesia",
      avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150&auto=format&fit=crop",
    },
    {
      text: "Fasilitas bersama seperti dapur modern, kulkas rapi, sediaan air galon gratis, hingga keberadaan mesin cuci sangat memangkas pengeluaran bulanan serta menghemat waktu krusial saya sebagai karyawan swasta. Proses pengajuan sewa secepat kilat huni.",
      name: "Derry Hartanto",
      role: "Business Developer Analyst, Retail Group",
      avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150&auto=format&fit=crop",
    },
  ];

  const handlePrev = () => {
    setCurrentIndex((prev) => (prev === 0 ? testimonials.length - 1 : prev - 1));
  };

  const handleNext = () => {
    setCurrentIndex((prev) => (prev === testimonials.length - 1 ? 0 : prev + 1));
  };

  const current = testimonials[currentIndex];

  return (
    <section className="py-20 bg-white border-b border-neutral-100">
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Testimonial Header row */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-12">
          <div className="lg:col-span-6">
            <h2 className="font-sans font-bold text-3xl md:text-4xl text-neutral-900 tracking-tight">
              / Testimonial
            </h2>
          </div>
          <div className="lg:col-span-6">
            <p className="font-sans text-neutral-500 text-xs md:text-sm leading-relaxed font-light">
              Dengarkan langsung cerita autentik dari para penyewa huni yang telah menikmati kenyamanan, keamanan sistem cerdas, dan integrasi operasional digital kami.
            </p>
          </div>
        </div>

        {/* Highlight Quote structure */}
        <div className="bg-neutral-50/40 border border-neutral-100 rounded-3xl p-8 md:p-14 relative flex flex-col justify-between min-h-80 shadow-2xs">
          
          {/* Quote bubble icon background decor */}
          <div className="absolute top-8 right-8 text-neutral-200/50 pointer-events-none">
            <Quote className="h-16 w-16 rotate-180" />
          </div>

          {/* Actual quote text */}
          <div className="max-w-4xl">
            <p className="font-sans text-lg md:text-2xl text-neutral-900 tracking-tight leading-relaxed italic font-light">
              "{current.text}"
            </p>
          </div>

          {/* Author info & Slider indices controllers matching reference */}
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-6 mt-10">
            
            {/* Author Profile details on left */}
            <div className="flex items-center gap-4">
              <img
                src={current.avatar}
                alt={current.name}
                className="h-12 w-12 rounded-full object-cover border border-neutral-200"
              />
              <div>
                <h4 className="font-sans font-semibold text-sm text-neutral-900">{current.name}</h4>
                <p className="font-sans text-[11px] text-neutral-400 font-light mt-0.5">{current.role}</p>
              </div>
            </div>

            {/* Slider navigations on right */}
            <div className="flex items-center gap-4 self-end md:self-auto">
              
              {/* Pagination indicators index state */}
              <div className="flex items-center gap-2 text-neutral-400 text-xs font-semibold font-mono">
                <button
                  onClick={handlePrev}
                  className="h-9 w-9 border border-neutral-200 hover:border-neutral-900 rounded-full flex items-center justify-center text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer"
                  aria-label="Previous testimonial"
                >
                  <ChevronLeft className="h-4.5 w-4.5" />
                </button>

                <span className="text-neutral-800">
                  {String(currentIndex + 1).padStart(2, "0")}
                </span>
                <span className="h-px w-10 bg-neutral-200 block" />
                <span>
                  {String(testimonials.length).padStart(2, "0")}
                </span>

                <button
                  onClick={handleNext}
                  className="h-9 w-9 border border-neutral-200 hover:border-neutral-900 rounded-full flex items-center justify-center text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer"
                  aria-label="Next testimonial"
                >
                  <ChevronRight className="h-4.5 w-4.5" />
                </button>
              </div>

            </div>

          </div>

        </div>

      </div>
    </section>
  );
}
