<section id="proceso" class="border-y border-slate-800/70 bg-slate-950/60">
  <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20 space-y-14">
    <!-- Cómo trabajamos -->
    <div>
      <div class="max-w-2xl">
        <span class="text-xs font-semibold uppercase tracking-wider text-cyan-400">Proceso de trabajo</span>
        <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Cómo llevamos tu idea a internet en 4 pasos</h2>
      </div>

      <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
          ['num' => '01', 'title' => 'Conversamos tu idea', 'desc' => 'Nos cuentas por WhatsApp o formulario qué vende tu negocio y qué objetivo quieres lograr.'],
          ['num' => '02', 'title' => 'Propuesta clara', 'desc' => 'Definimos alcance, tiempo de entrega y presupuesto transparente en USD o bolívares (BCV).'],
          ['num' => '03', 'title' => 'Diseño y desarrollo', 'desc' => 'Construimos tu web o sistema con avances visibles en vivo para que apruebes cada detalle.'],
          ['num' => '04', 'title' => 'Publicación y soporte', 'desc' => 'Dejamos tu enlace listo con HTTPS para compartir en redes y te acompañamos en el arranque.'],
        ] as $step)
          <div class="glass-card min-w-0 rounded-2xl p-5 space-y-2.5">
            <span class="inline-block font-mono text-xs font-extrabold text-emerald-400 bg-emerald-500/10 border border-emerald-500/25 rounded-lg px-2.5 py-1">
              Paso {{ $step['num'] }}
            </span>
            <h3 class="text-base font-bold text-white">{{ $step['title'] }}</h3>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">{{ $step['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Preguntas Frecuentes (FAQ) -->
    <div class="grid gap-8 lg:grid-cols-12">
      <div class="lg:col-span-4">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Preguntas frecuentes</span>
        <h2 class="mt-1 text-2xl font-bold text-white">Resolvemos tus dudas antes de empezar</h2>
        <p class="mt-2.5 text-sm text-slate-400 leading-relaxed">
          ¿Tienes una pregunta específica sobre tu negocio? Escríbenos directo y te orientamos sin compromiso.
        </p>
      </div>

      <div class="lg:col-span-8 space-y-3">
        @foreach ([
          ['q' => '¿En cuánto tiempo entregan una página web, menú digital o catálogo?', 'a' => 'Un Menú Digital QR o Catálogo Virtual suele entregarse en 3 a 5 días hábiles. Una Web Corporativa PyME toma entre 5 y 10 días, y un sistema a la medida (POS, citas o gestión interna) se planifica por entregas semanales.'],
          ['q' => '¿Se puede pagar en bolívares (tasa BCV) o en divisas?', 'a' => 'Sí. Aceptamos Pago Móvil y transferencias en bolívares calculados a tasa oficial BCV, así como divisas en efectivo o pagos digitales. Generalmente se trabaja con 50% al iniciar y 50% al entregar.'],
          ['q' => '¿Mi página se verá bien en teléfonos y la podré poner en Instagram?', 'a' => 'Totalmente. Diseñamos pensando primero en teléfonos móviles (donde llega la mayoría de tus clientes) y configuramos tu enlace con título, descripción e imagen profesional para WhatsApp, Instagram, TikTok y Facebook.'],
          ['q' => '¿Puedo cambiar mis precios, productos o textos luego?', 'a' => 'Sí. Te entregamos un panel sencillo (o soporte de actualización) para que cambies precios, fotos y productos cuando lo necesites, sin depender de nadie.'],
        ] as $faq)
          <details class="group glass-card rounded-2xl p-4 sm:p-5">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-semibold text-white">
              <span>{{ $faq['q'] }}</span>
              <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-emerald-400 transition-transform group-open:rotate-180"></i>
            </summary>
            <p class="mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed border-t border-slate-800/80 pt-3">
              {{ $faq['a'] }}
            </p>
          </details>
        @endforeach
      </div>
    </div>
  </div>
</section>
