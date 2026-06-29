import { useState } from "react";
import { ChevronDown, ChevronUp } from "lucide-react";

export default function FaqAccordion() {
  const [openIndex, setOpenIndex] = useState<number | null>(0);

  const faqs = [
    {
      q: "Apakah ada batas minimal durasi sewa di KostKu?",
      a: "Ya, minimal durasi sewa standar adalah 3 bulan (tiga bulan) untuk semua tipe kamar guna mementingkan kenyamanan perputaran warga huni. Kami juga menawarkan potongan harga menarik khusus untuk opsi sewa tahunan yang dibayarkan di muka.",
    },
    {
      q: "Bagaimana sistem penagihan pembayaran sewa bulanan?",
      a: "Tagihan sewa bulanan otomatis diterbitkan melalui sistem portal admin digital kami pada tanggal 25 setiap bulannya. Pembayaran dapat dituntaskan secara non-tunai via transfer bank utama, Virtual Account (VA), kartu kredit, maupun e-wallet tepercaya.",
    },
    {
      q: "Apakah biaya sewa bulanan sudah termasuk tagihan listrik?",
      a: "Tergantung tipe kamar. Untuk Tipe Standard, tagihan utilitas wifi berkecepatan tinggi, air bersih, kuota kebersihan, serta listrik sudah include penuh. Sedangkan untuk Tipe AC dan En-Suite, sistem kelistrikan memanfaatkan token mandiri (PLN Prabayar) sehingga penyewa dapat mengontrol kebutuhan energinya secara fleksibel.",
    },
    {
      q: "Bagaimana aturan kunjungan tamu atau kerabat penyeberangan?",
      a: "Demi menjaga privasi kolektif huni, tamu luar kunjungan biasa diperbolehkan berada di area sosial / tunggu bersama huni maksimal hingga pukul 21:00 WIB. Bagi kerabat kandung sesama jenis kelamin yang berniat menginap sementara, wajib melapor kepada staf admin minimal 1x24 jam sebelumnya demi regulasi kenyamanan lingkungan kami.",
    },
    {
      q: "Apakah seluruh unit dilengkapi dengan fasilitas smart lock?",
      a: "Ya, demi meningkatkan kemantapan keamanan penyeberangan, mayoritas kompleks KostKu kami (terutama Tipe AC & En-Suite) menggunakan sistem Smart Card Access serta smart door lock modern pada akses pintu gerbang utama dan pintu kamar individual.",
    },
  ];

  const toggleFaq = (index: number) => {
    setOpenIndex(openIndex === index ? null : index);
  };

  return (
    <section id="faq" className="py-20 bg-neutral-50/50">
      <div className="max-w-7xl mx-auto px-6">
        
        {/* Section title */}
        <div className="max-w-3xl mb-14">
          <h2 className="font-sans font-bold text-3xl md:text-4xl text-neutral-900 tracking-tight">
            / Frequently Asked Question
          </h2>
          <p className="font-sans text-neutral-500 text-xs md:text-sm mt-2">
            Butuh jawaban cepat terkait layanan operasional KostKu? Kami rangkum beberapa pertanyaan reguler dari para calon penyewa di sini.
          </p>
        </div>

        {/* Split grid layout: Accordison Left vs Image Right */}
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          
          {/* Accordion List (Left side - Col 7) */}
          <div className="lg:col-span-7 flex flex-col gap-3">
            {faqs.map((faq, idx) => {
              const isOpen = openIndex === idx;
              return (
                <div
                  key={idx}
                  className="bg-white border border-neutral-100 rounded-xl overflow-hidden transition-all duration-300 shadow-2xs hover:border-neutral-200"
                >
                  {/* Collapsible Header */}
                  <button
                    onClick={() => toggleFaq(idx)}
                    type="button"
                    className="w-full text-left px-5 py-4.5 flex items-center justify-between gap-4 font-sans font-semibold text-xs md:text-sm text-neutral-800 hover:text-neutral-950 focus:outline-hidden"
                  >
                    <span>{faq.q}</span>
                    <span className="p-1 rounded-full bg-neutral-50 border border-neutral-100 text-neutral-400 flex-shrink-0 transition-transform">
                      {isOpen ? <ChevronUp className="h-4 w-4" /> : <ChevronDown className="h-4 w-4" />}
                    </span>
                  </button>

                  {/* Body Text */}
                  <div
                    className={`transition-all duration-300 ease-in-out ${
                      isOpen ? "max-h-56 border-t border-neutral-50 opacity-100" : "max-h-0 opacity-0 pointer-events-none"
                    } overflow-hidden`}
                  >
                    <p className="p-5 font-sans text-neutral-500 text-xs md:text-sm leading-relaxed font-light bg-neutral-50/20">
                      {faq.a}
                    </p>
                  </div>
                </div>
              );
            })}
          </div>

          {/* Editorial Content / Photo Block (Right side - Col 5) */}
          <div className="lg:col-span-5 flex flex-col gap-6 lg:pl-4">
            <div>
              <p className="text-[10px] font-bold uppercase tracking-widest text-neutral-400 mb-2">
                / HUBUNGI TIM SUPPORT
              </p>
              <h3 className="font-sans font-bold text-xl text-neutral-900 leading-tight">
                Punya Pertanyaan Khusus Yang Belum Terjawab?
              </h3>
              <p className="font-sans text-neutral-500 text-xs md:text-sm leading-relaxed font-light mt-3">
                Tim representative customer relations KostKu bersiap siaga menjawab setiap ganjalan pertanyaan, 
                mulai dari detail perizinan huni, peninjauan lokasi kamar langsung, hingga verifikasi berkas kontrak. 
                Kami mengutamakan transparansi penuh tanpa biaya siluman tersembunyi.
              </p>
            </div>

            {/* Premium editorial architecture photo from Unsplash */}
            <div className="rounded-2xl overflow-hidden aspect-4/3 shadow-xs">
              <img
                src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=800&auto=format&fit=crop"
                alt="KostKu Minimal Studio Interior"
                className="w-full h-full object-cover filter brightness-95 saturate-[0.8] hover:scale-101 transition-transform duration-500"
              />
            </div>
          </div>

        </div>
      </div>
    </section>
  );
}
