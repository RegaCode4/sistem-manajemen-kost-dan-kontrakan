import { HTMLAttributes, ReactNode } from "react";

interface BadgeProps extends HTMLAttributes<HTMLSpanElement> {
  variant?: "success" | "neutral" | "brand" | "occupied" | "maintenance" | "alert";
  children?: ReactNode;
  className?: string;
}

export default function Badge({ children, variant = "neutral", className = "", ...props }: BadgeProps) {
  const baseStyles = "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider transition-all duration-300";
  
  const variants = {
    neutral: "bg-neutral-100 text-neutral-800 border border-neutral-200/50",
    brand: "bg-neutral-900 text-white",
    success: "bg-emerald-50 text-emerald-800 border border-emerald-100 font-medium",
    occupied: "bg-neutral-50 text-neutral-400 border border-neutral-100 font-light",
    maintenance: "bg-amber-50 text-amber-700 border border-amber-100 font-medium",
    alert: "bg-neutral-900 text-neutral-100 border border-neutral-800 animate-pulse font-semibold"
  };

  return (
    <span
      className={`${baseStyles} ${variants[variant]} ${className}`}
      {...props}
    >
      {variant === "alert" && (
        <span className="relative flex h-1.5 w-1.5">
          <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
          <span className="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
        </span>
      )}
      {children}
    </span>
  );
}
