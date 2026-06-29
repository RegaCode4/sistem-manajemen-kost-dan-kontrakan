import { Shield, Sparkles, Home, Smile } from "lucide-react";

export default function MarqueeStrip() {
  const words = [
    { text: "NYAMAN", icon: <Home className="h-4 w-4 inline md:h-6 md:w-6" /> },
    { text: "AMAN", icon: <Shield className="h-4 w-4 inline md:h-6 md:w-6" /> },
    { text: "BERSIH", icon: <Sparkles className="h-4 w-4 inline md:h-6 md:w-6" /> },
    { text: "EKSKLUSIF", icon: <Smile className="h-4 w-4 inline md:h-6 md:w-6" /> },
    { text: "MODERN", icon: <Sparkles className="h-4 w-4 inline md:h-6 md:w-6" /> },
  ];

  return (
    <div className="bg-neutral-950 text-neutral-100 py-8 overflow-hidden relative select-none w-full">
      {/* Absolute faint border guidelines for architectural layout look */}
      <div className="absolute top-0 bottom-0 left-0 right-0 border-y border-neutral-800 pointer-events-none opacity-40" />

      {/* Repeating looping block */}
      <div className="flex whitespace-nowrap gap-12 font-sans font-bold text-3xl md:text-5xl lg:text-6xl tracking-widest text-white/90 uppercase items-center">
        
        {/* Row 1 loops */}
        <div className="flex shrink-0 animate-[marquee_25s_linear_infinite] items-center gap-12">
          {words.map((item, idx) => (
            <div key={`left-${idx}`} className="flex items-center gap-6 md:gap-8">
              <span>{item.text}</span>
              <span className="text-neutral-700">{item.icon}</span>
            </div>
          ))}
          {/* Repeating for seamless transition */}
          {words.map((item, idx) => (
            <div key={`left-repeat-${idx}`} className="flex items-center gap-6 md:gap-8">
              <span>{item.text}</span>
              <span className="text-neutral-700">{item.icon}</span>
            </div>
          ))}
        </div>

        {/* Row 2 loops (matches behind) */}
        <div className="flex shrink-0 animate-[marquee_25s_linear_infinite] items-center gap-12" aria-hidden="true">
          {words.map((item, idx) => (
            <div key={`right-${idx}`} className="flex items-center gap-6 md:gap-8">
              <span>{item.text}</span>
              <span className="text-neutral-700">{item.icon}</span>
            </div>
          ))}
          {words.map((item, idx) => (
            <div key={`right-repeat-${idx}`} className="flex items-center gap-6 md:gap-8">
              <span>{item.text}</span>
              <span className="text-neutral-700">{item.icon}</span>
            </div>
          ))}
        </div>

      </div>

      {/* Styled inline Keyframes injected for standard support */}
      <style>{`
        @keyframes marquee {
          0% { transform: translate3d(0, 0, 0); }
          100% { transform: translate3d(-50%, 0, 0); }
        }
      `}</style>
    </div>
  );
}
