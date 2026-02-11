<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#ffffff"> <title>Mi Stock & Menú 🏠</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📦</text></svg>">

    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 h-screen flex flex-col overflow-hidden" 
      x-data="{ 
          currentTab: '{{ request('tab', session('tab', 'inventario')) }}', 
          subTabInv: 'refri', 
          subTabCombo: 'todos', 
          isLoading: false,
          searchQuery: '',
          stockModificado: false,

          // IR AL PLANIFICADOR (INTELIGENTE)
          irAPlanificador() {
              if (this.stockModificado) {
                  this.isLoading = true;
                  window.location.href = '?tab=planificador';
              } else {
                  this.currentTab = 'planificador';
              }
          },

          // ELIMINAR DEL PLAN (Forzando recarga para actualizar stock virtual)
          eliminarDelPlan(id) {
              if(!confirm('¿Quitar del plan?')) return;
              this.isLoading = true;
              fetch('/plan/' + id, { 
                  method: 'DELETE', 
                  headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json', 'Accept': 'application/json' }
              }).then(response => {
                  if (response.ok) window.location.href = '?tab=planificador';
              });
          },

          // ELIMINAR PRODUCTO (Optimista)
          eliminarProducto(id, nombre) {
              if(!confirm('¿Eliminar ' + nombre + '?')) return;
              const fila = document.getElementById('fila-' + id);
              if(fila) { 
                  fila.style.transition = 'all 0.3s ease';
                  fila.style.opacity = '0'; 
                  fila.style.transform = 'translateX(20px)';
                  setTimeout(() => fila.remove(), 300); 
              }
              fetch('/producto/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }});
          }
      }">

    <div x-show="isLoading" class="fixed inset-0 z-200 bg-white/90 backdrop-blur-sm flex flex-col items-center justify-center transition-opacity" style="display: none;">
        <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-black mb-4"></div>
        <p class="font-bold text-gray-900 animate-pulse">Guardando...</p>
    </div>

    <header class="bg-white pt-6 pb-4 px-6 shadow-sm z-20 flex justify-between items-center transition-all duration-300">
        <div>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider" 
               x-text="currentTab === 'inventario' ? 'MI STOCK' : (currentTab === 'combos' ? 'MIS RECETAS' : (currentTab === 'planificador' ? 'MI SEMANA' : 'CONFIGURACIÓN'))"></p>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight leading-none mt-1">
                <span x-show="currentTab === 'inventario'">Hola, Ángel 👋</span>
                <span x-show="currentTab === 'combos'">Combos y Platos</span>
                <span x-show="currentTab === 'planificador'">Planificador</span>
                <span x-show="currentTab === 'ajustes'">Ajustes de Stock</span>
            </h1>
        </div>
        <div class="w-10 h-10 rounded-full bg-yellow-100 border-2 border-white shadow-md flex items-center justify-center text-yellow-700 font-bold">A</div>
    </header>

    <main class="flex-1 overflow-y-auto hide-scroll pb-28 bg-gray-50 relative">
        
        <div x-show="currentTab === 'inventario'" x-transition:enter="transition ease-out duration-300">
            <div class="px-6 pt-4 pb-24">
                <div class="sticky top-0 bg-gray-50 z-20 pb-4 pt-2">
                    <div class="flex p-1 bg-gray-200 rounded-xl mb-4">
                        <button @click="subTabInv = 'refri'" :class="subTabInv === 'refri' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm font-bold transition-all">❄️ Refri</button>
                        <button @click="subTabInv = 'alacena'" :class="subTabInv === 'alacena' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm font-bold transition-all">📦 Alacena</button>
                    </div>
                    <div class="relative">
                        <input type="text" x-model="searchQuery" placeholder="Buscar producto..." class="w-full bg-white border border-gray-200 rounded-xl py-3 pl-10 pr-4 text-sm font-bold focus:outline-none focus:border-black transition shadow-sm">
                        <svg class="w-4 h-4 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                <div x-show="subTabInv === 'refri'" class="space-y-3">
                    @foreach($perecibles as $prod)
                    <div x-show="'{{ strtolower($prod->nombre) }}'.includes(searchQuery.toLowerCase())" 
                         x-data="{ 
                             stock: {{ (float)$prod->stock_actual }}, 
                             min: {{ (float)$prod->stock_minimo }}, 
                             actualizar(cant) {
                                 this.stock = Math.max(0, parseFloat((this.stock + cant).toFixed(2))); 
                                 stockModificado = true; 
                                 fetch('/producto/{{ $prod->id }}/ajustar', { 
                                     method: 'POST', 
                                     headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                     body: JSON.stringify({ cantidad: cant })
                                 });
                             }
                         }"
                         class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col gap-3 transition-all"
                         :class="stock <= min ? 'border-red-100 bg-red-50/30' : ''">
                        
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl bg-gray-50 border border-gray-100">❄️</div>
                                <div><p class="font-bold text-gray-800 leading-tight text-lg">{{ $prod->nombre }}</p><p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">{{ $prod->unidad_medida }}</p></div>
                            </div>
                            <template x-if="stock <= min"><span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-1 rounded-full animate-pulse">COMPRAR</span></template>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-1">
                            <button @click="actualizar(-1)" class="w-10 h-10 flex items-center justify-center bg-white rounded-lg shadow-sm text-gray-400 hover:text-red-500 font-bold text-lg active:scale-90 transition">-</button>
                            <span class="font-black text-xl text-gray-800" x-text="stock"></span>
                            <button @click="actualizar(1)" class="w-10 h-10 flex items-center justify-center bg-black rounded-lg shadow-sm text-white hover:bg-gray-800 font-bold text-lg active:scale-90 transition">+</button>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden mt-1"><div class="h-full transition-all duration-500" :class="stock <= min ? 'bg-red-500' : 'bg-green-500'" :style="'width: ' + Math.min((stock / (min * 3)) * 100, 100) + '%'"></div></div>
                    </div>
                    @endforeach
                </div>

                <div x-show="subTabInv === 'alacena'" class="space-y-3" style="display: none;">
                    @foreach($noPerecibles as $prod)
                    <div x-show="'{{ strtolower($prod->nombre) }}'.includes(searchQuery.toLowerCase())" 
                         x-data="{ 
                             stock: {{ (float)$prod->stock_actual }}, 
                             min: {{ (float)$prod->stock_minimo }}, 
                             actualizar(cant) {
                                 this.stock = Math.max(0, parseFloat((this.stock + cant).toFixed(2))); 
                                 stockModificado = true; 
                                 fetch('/producto/{{ $prod->id }}/ajustar', { 
                                     method: 'POST', 
                                     headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                     body: JSON.stringify({ cantidad: cant })
                                 });
                             }
                         }"
                         class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex flex-col gap-3 transition-all"
                         :class="stock <= min ? 'border-orange-100 bg-orange-50/30' : ''">
                        
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl bg-gray-50 border border-gray-100">📦</div>
                                <div><p class="font-bold text-gray-800 leading-tight text-lg">{{ $prod->nombre }}</p><p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">{{ $prod->unidad_medida }}</p></div>
                            </div>
                            <template x-if="stock <= min"><span class="bg-orange-100 text-orange-600 text-[10px] font-bold px-2 py-1 rounded-full">COMPRAR</span></template>
                        </div>
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-1">
                            <button @click="actualizar(-1)" class="w-10 h-10 flex items-center justify-center bg-white rounded-lg shadow-sm text-gray-400 hover:text-red-500 font-bold text-lg active:scale-90 transition">-</button>
                            <span class="font-black text-xl text-gray-800" x-text="stock"></span>
                            <button @click="actualizar(1)" class="w-10 h-10 flex items-center justify-center bg-black rounded-lg shadow-sm text-white hover:bg-gray-800 font-bold text-lg active:scale-90 transition">+</button>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full overflow-hidden mt-1"><div class="h-full transition-all duration-500" :class="stock <= min ? 'bg-orange-400' : 'bg-green-500'" :style="'width: ' + Math.min((stock / (min * 3)) * 100, 100) + '%'"></div></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div x-show="currentTab === 'combos'" style="display: none;" class="px-6 pt-4 pb-24">
            <div x-data="{ 
                openRecetaModal: false, esEdicion: false, urlAction: '{{ route('combo.store') }}', formMethod: 'POST',
                nombre: '', tipo: 'almuerzo', ingredientesTemp: [], prodSeleccionado: '', cantSeleccionada: 1,
                abrirCrear() { this.esEdicion=false; this.urlAction='{{ route('combo.store') }}'; this.formMethod='POST'; this.nombre=''; this.tipo='almuerzo'; this.ingredientesTemp=[]; this.openRecetaModal=true; },
                abrirEditar(c) { this.esEdicion=true; this.urlAction='/combo/'+c.id; this.formMethod='POST'; this.nombre=c.nombre; this.tipo=c.tipo; this.ingredientesTemp=c.productos.map(p=>({id:p.id, nombre:p.nombre, cantidad:parseFloat(p.pivot.cantidad_requerida)})); this.openRecetaModal=true; },
                agregarIngrediente() { if(this.prodSeleccionado==='')return; let s=document.getElementById('select-prod'); let n=s.options[s.selectedIndex].text; this.ingredientesTemp.push({id:this.prodSeleccionado, nombre:n, cantidad:this.cantSeleccionada}); this.prodSeleccionado=''; this.cantSeleccionada=1; },
                borrarIngrediente(i) { this.ingredientesTemp.splice(i,1); }
            }">
                <button @click="abrirCrear()" class="w-full bg-black text-white py-4 rounded-2xl font-bold shadow-lg flex items-center justify-center gap-2 mb-6 active:scale-95 transition"><span class="text-xl">👨‍🍳</span> Crear Nueva Receta</button>
                <div class="flex gap-2 mb-6 overflow-x-auto hide-scroll pb-2">
                    <button @click="subTabCombo = 'todos'" :class="subTabCombo === 'todos' ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200'" class="px-5 py-2 rounded-full font-bold text-xs whitespace-nowrap transition shadow-sm">🔥 Todo</button>
                    <button @click="subTabCombo = 'almuerzo'" :class="subTabCombo === 'almuerzo' ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200'" class="px-5 py-2 rounded-full font-bold text-xs whitespace-nowrap transition shadow-sm">🥘 Almuerzos</button>
                    <button @click="subTabCombo = 'cena'" :class="subTabCombo === 'cena' ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200'" class="px-5 py-2 rounded-full font-bold text-xs whitespace-nowrap transition shadow-sm">🌙 Cenas</button>
                    <button @click="subTabCombo = 'desayuno'" :class="subTabCombo === 'desayuno' ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200'" class="px-5 py-2 rounded-full font-bold text-xs whitespace-nowrap transition shadow-sm">☀️ Desayunos</button>
                    <button @click="subTabCombo = 'snack'" :class="subTabCombo === 'snack' ? 'bg-black text-white' : 'bg-white text-gray-600 border border-gray-200'" class="px-5 py-2 rounded-full font-bold text-xs whitespace-nowrap transition shadow-sm">🍿 Snacks</button>
                </div>
                <div class="space-y-4 min-h-[200px]">
                    @if($combos->isEmpty()) <div class="text-center py-10 opacity-50"><p class="text-4xl mb-2">🤷‍♂️</p><p class="font-bold">No hay recetas.</p></div> @else
                        @foreach($combos as $combo)
                        <div x-show="subTabCombo === 'todos' || subTabCombo === '{{ $combo->tipo }}'" class="relative overflow-hidden rounded-3xl shadow-lg bg-white border border-gray-100">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-linear-to-bl from-yellow-200 to-transparent rounded-bl-full opacity-50"></div>
                            <div class="p-6 relative z-10">
                                <div class="flex justify-between items-start mb-2">
                                    <div><span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1 block">{{ $combo->tipo }}</span><h3 class="text-xl font-black text-gray-800 leading-tight">{{ $combo->nombre }}</h3></div>
                                    <div class="flex gap-2">
                                        <button @click='abrirEditar(@json($combo))' class="bg-gray-100 w-8 h-8 rounded-full flex items-center justify-center text-blue-500 hover:bg-blue-50 transition">✏️</button>
                                        <form action="{{ route('combo.destroy', $combo->id) }}" method="POST" onsubmit="return confirm('¿Borrar?');" @submit="isLoading = true">@csrf @method('DELETE')<button type="submit" class="bg-gray-100 w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition">✕</button></form>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2 mb-2 mt-2">
                                    @foreach($combo->productos as $ing)
                                        <span class="text-[10px] px-2 py-1 rounded border font-semibold flex items-center gap-1 bg-gray-50 border-gray-200 text-gray-600">{{ $ing->nombre }} <span class="opacity-50 text-[9px]">({{ (float)$ing->pivot->cantidad_requerida }})</span></span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                <div x-show="openRecetaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="openRecetaModal = false"></div>
                    <div class="bg-white w-full max-w-lg rounded-3xl p-0 relative z-10 shadow-2xl flex flex-col max-h-[90vh]">
                        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-3xl"><h3 class="text-xl font-black text-gray-800" x-text="esEdicion ? 'Editar Receta' : 'Nueva Receta'"></h3><button @click="openRecetaModal = false" class="text-gray-400 hover:text-black font-bold text-xl">✕</button></div>
                        <div class="overflow-y-auto p-6 space-y-6">
                            <form :action="urlAction" method="POST" @submit="isLoading = true">
                                @csrf <template x-if="esEdicion"><input type="hidden" name="_method" value="PUT"></template>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="col-span-2"><label class="text-[10px] font-bold text-gray-400 uppercase">Nombre</label><input type="text" name="nombre" x-model="nombre" class="w-full border-b-2 border-gray-100 py-2 focus:outline-none focus:border-black font-bold text-lg" required></div>
                                    <div><label class="text-[10px] font-bold text-gray-400 uppercase">Tipo</label><select name="tipo" x-model="tipo" class="w-full border-b-2 border-gray-100 py-2 bg-transparent focus:outline-none font-bold text-gray-700"><option value="almuerzo">Almuerzo</option><option value="cena">Cena</option><option value="desayuno">Desayuno</option><option value="snack">Snack</option></select></div>
                                </div>
                                <div class="bg-blue-50 p-4 rounded-xl mt-4"><div class="flex gap-2 mb-2"><select id="select-prod" x-model="prodSeleccionado" class="flex-1 rounded-lg border-gray-200 text-sm p-2"><option value="">-- Elegir --</option>@foreach($productos->groupBy('categoria.nombre') as $cat => $items)<optgroup label="{{ $cat }}">@foreach($items as $item)<option value="{{ $item->id }}">{{ $item->nombre }} ({{ $item->unidad_medida }})</option>@endforeach</optgroup>@endforeach</select><input type="number" x-model="cantSeleccionada" class="w-16 rounded-lg border-gray-200 text-center text-sm p-2" min="0.1" step="0.1" placeholder="Cant"></div><button type="button" @click="agregarIngrediente()" :disabled="prodSeleccionado === ''" class="w-full bg-blue-600 text-white rounded-lg py-2 text-sm font-bold shadow">+ Agregar</button></div>
                                <div x-show="ingredientesTemp.length > 0" class="mt-4"><div class="space-y-2"><template x-for="(ing, index) in ingredientesTemp" :key="index"><div class="flex justify-between items-center bg-white border border-gray-200 p-2 rounded-lg shadow-sm"><div class="flex items-center gap-2"><span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs font-bold" x-text="ing.cantidad"></span><span class="font-semibold text-gray-800 text-sm" x-text="ing.nombre"></span></div><input type="hidden" :name="'ingredientes[' + index + '][id]'" :value="ing.id"><input type="hidden" :name="'ingredientes[' + index + '][cantidad]'" :value="ing.cantidad"><button type="button" @click="borrarIngrediente(index)" class="text-red-400 hover:text-red-600 font-bold px-2">✕</button></div></template></div></div>
                                <div class="pt-4"><button type="submit" :disabled="ingredientesTemp.length === 0" class="w-full bg-black text-white py-4 rounded-xl font-bold text-lg shadow-xl hover:bg-gray-800 disabled:bg-gray-300 disabled:cursor-not-allowed"><span x-text="esEdicion ? 'Actualizar Receta' : 'Guardar Receta'"></span></button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="currentTab === 'planificador'" style="display: none;" class="px-6 pt-4 pb-24">
            <div x-data="{ openPlanModal: false, diaSeleccionado: '' }">
                <div class="space-y-6">
                    @php $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo']; @endphp
                    @foreach($dias as $dia)
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-bold text-gray-800">{{ $dia }}</h3>
                            <button @click="openPlanModal = true; diaSeleccionado = '{{ $dia }}'" class="bg-black text-white rounded-full w-8 h-8 flex items-center justify-center shadow hover:scale-110 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg></button>
                        </div>
                        <div class="space-y-2">
                            @if(isset($planificacion[$dia]))
                                @foreach($planificacion[$dia] as $plan)
                                <div x-data="{ openInfo: false }" id="plan-{{ $plan->id }}" class="bg-gray-50 rounded-xl border border-gray-100 transition-all duration-300">
                                    <div class="flex items-center justify-between p-3" @click="openInfo = !openInfo">
                                        <div class="flex items-center gap-3">
                                            <div class="w-2 h-2 rounded-full {{ $plan->semaforo_real === 'green' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                            <div><p class="text-sm font-bold text-gray-800">{{ $plan->combo->nombre }}</p><p class="text-[10px] text-gray-400 uppercase tracking-wide">{{ $plan->combo->tipo ?? 'Comida' }}</p></div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @if($plan->semaforo_real !== 'green') <span class="text-[10px] font-bold text-red-500 bg-red-50 px-2 py-0.5 rounded">Faltan cosas ▼</span> @endif
                                            <button @click.stop="eliminarDelPlan({{ $plan->id }})" class="text-gray-300 hover:text-red-500 px-2 font-bold z-10">✕</button>
                                        </div>
                                    </div>
                                    <div x-show="openInfo" x-collapse class="px-3 pb-3 pt-0 border-t border-gray-100/50">
                                        @if($plan->semaforo_real === 'green')
                                            <p class="text-xs text-green-600 font-bold mt-2">✅ Tienes todos los ingredientes.</p>
                                        @else
                                            <p class="text-xs text-red-500 font-bold mt-2 mb-1 uppercase">Te falta comprar:</p>
                                            <ul class="space-y-1">@foreach($plan->faltantes_detalle as $falta)<li class="text-xs text-gray-600 flex justify-between"><span>• {{ $falta['nombre'] }}</span><span class="font-bold text-red-500">Falta {{ (float)$falta['falta'] }} {{ $falta['unidad'] }}</span></li>@endforeach</ul>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="text-center py-4 border-2 border-dashed border-gray-100 rounded-xl"><p class="text-xs text-gray-300 font-bold">Nada planeado</p></div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div x-show="openPlanModal" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center" style="display: none;">
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="openPlanModal = false"></div>
                    <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-6 relative z-10 h-[80vh] flex flex-col transition-transform transform">
                        <div class="flex justify-between items-center mb-4">
                            <div><p class="text-xs text-gray-400 font-bold uppercase">Agregando a</p><h2 class="text-2xl font-black text-gray-900" x-text="diaSeleccionado"></h2></div>
                            <button @click="openPlanModal = false" class="bg-gray-100 rounded-full p-2 text-gray-500">✕</button>
                        </div>
                        <div class="flex-1 overflow-y-auto hide-scroll space-y-6 pb-10">
                            @foreach($combos->groupBy('tipo') as $tipo => $grupoCombos)
                            <div>
                                <h3 class="font-extrabold text-gray-800 text-sm uppercase mb-2 tracking-wider sticky top-0 bg-white py-2 z-10">{{ ucfirst($tipo) }}s</h3>
                                <div class="space-y-3">
                                    @foreach($grupoCombos as $combo)
                                    <form action="{{ route('plan.store') }}" method="POST" @submit="isLoading = true">
                                        @csrf <input type="hidden" name="dia" :value="diaSeleccionado"><input type="hidden" name="combo_id" value="{{ $combo->id }}">
                                        @php $semReal = $combo->semaforo_real ?? 'red'; $faltantesReal = $combo->faltantes_virtual ?? 0; @endphp
                                        <button type="submit" class="w-full text-left bg-white border border-gray-100 p-4 rounded-2xl shadow-sm hover:shadow-md transition flex justify-between items-center group active:scale-95">
                                            <div>
                                                <h4 class="font-bold text-gray-800 text-lg">{{ $combo->nombre }}</h4>
                                                <div class="flex items-center gap-2 mt-1">
                                                    @if($semReal === 'green') <span class="text-[10px] text-green-600 font-bold bg-green-50 px-2 py-0.5 rounded">✅ Alcanza (Sobra stock)</span>
                                                    @elseif($semReal === 'orange') <span class="text-[10px] text-orange-500 font-bold bg-orange-50 px-2 py-0.5 rounded">⚠️ Ajustado (Faltan {{ $faltantesReal }})</span>
                                                    @else <span class="text-[10px] text-red-500 font-bold bg-red-50 px-2 py-0.5 rounded">🛒 Insuficiente</span> @endif
                                                </div>
                                            </div>
                                            <div class="w-4 h-4 rounded-full shadow-inner {{ $semReal === 'green' ? 'bg-green-500' : ($semReal === 'orange' ? 'bg-orange-400' : 'bg-red-500') }}"></div>
                                        </button>
                                    </form>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="currentTab === 'ajustes'" style="display: none;" class="px-6 pt-4">
            <div x-data="{ openModal: false }">
                <button @click="openModal = true" class="w-full bg-black text-white py-4 rounded-2xl font-bold shadow-lg flex items-center justify-center gap-2 mb-8 active:scale-95 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Agregar Nuevo Producto</button>
                <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="openModal = false"></div>
                    <div class="bg-white rounded-3xl p-6 w-full max-w-sm relative z-10 shadow-2xl">
                        <h3 class="text-xl font-bold mb-4 text-center">Nuevo Producto</h3>
                        <form action="{{ route('producto.store') }}" method="POST" class="space-y-4" @submit="isLoading = true">
                            @csrf
                            <div><label class="text-xs font-bold text-gray-400 uppercase">Nombre</label><input type="text" name="nombre" placeholder="Ej: Café" class="w-full border-b-2 border-gray-100 py-2 focus:outline-none focus:border-black font-bold text-lg" required></div>
                            <div><label class="text-xs font-bold text-gray-400 uppercase">Ubicación</label><select name="categoria_id" class="w-full border-b-2 border-gray-100 py-2 bg-transparent focus:outline-none font-medium" required><optgroup label="❄️ Refri">@foreach($categorias->where('es_perecible', 1) as $cat) <option value="{{ $cat->id }}">{{ $cat->nombre }}</option> @endforeach</optgroup><optgroup label="📦 Alacena">@foreach($categorias->where('es_perecible', 0) as $cat) <option value="{{ $cat->id }}">{{ $cat->nombre }}</option> @endforeach</optgroup></select></div>
                            <div class="flex gap-4"><div class="w-1/2"><label class="text-xs font-bold text-gray-400 uppercase">Unidad</label><select name="unidad_medida" class="w-full border-b-2 border-gray-100 py-2 bg-transparent focus:outline-none"><option value="unidad">Unidad</option><option value="kg">Kg</option><option value="lt">Litros</option><option value="bolsa">Bolsa</option><option value="lata">Lata</option></select></div><div class="w-1/2"><label class="text-xs font-bold text-gray-400 uppercase">Mínimo</label><input type="number" name="stock_minimo" value="1" class="w-full border-b-2 border-gray-100 py-2 focus:outline-none focus:border-red-500 font-bold text-lg text-red-500 text-center" required></div></div>
                            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold mt-4 shadow-lg">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
            <form action="{{ route('productos.updateAll') }}" method="POST" @submit="isLoading = true">
                @csrf
                <div class="space-y-8 pb-24">
                    @foreach($productos->groupBy('categoria.nombre') as $categoria => $items)
                    <div>
                        <h3 class="font-extrabold text-gray-300 text-[10px] uppercase tracking-widest mb-3 ml-2">{{ $categoria }}</h3>
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden divide-y divide-gray-50">
                            @foreach($items as $prod)
                            <div id="fila-{{ $prod->id }}" class="flex justify-between items-center p-4 hover:bg-gray-50 transition group">
                                <div class="flex items-center gap-3">
                                    <button type="button" @click="eliminarProducto({{ $prod->id }}, '{{ $prod->nombre }}')" class="text-gray-200 hover:text-red-500 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                    <div><p class="font-bold text-gray-800 text-sm">{{ $prod->nombre }}</p><p class="text-[10px] text-gray-400">Stock: {{ (float)$prod->stock_actual }}</p></div>
                                </div>
                                <div class="flex items-center bg-gray-50 rounded-lg px-3 py-1 border border-transparent focus-within:border-blue-500 focus-within:bg-white transition"><span class="text-[10px] text-gray-400 font-bold uppercase mr-2">Mín:</span><input type="number" name="minimos[{{ $prod->id }}]" value="{{ (float)$prod->stock_minimo }}" class="w-12 bg-transparent text-center font-bold text-gray-800 focus:outline-none text-sm"></div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="fixed bottom-24 left-0 w-full px-6 pointer-events-none flex justify-center z-20"><button type="submit" class="pointer-events-auto bg-gray-900 text-white px-8 py-3 rounded-full font-bold shadow-2xl flex items-center gap-2 transform transition hover:scale-105 active:scale-95 border border-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Guardar Cambios</button></div>
            </form>
        </div>
    </main>

    <nav class="fixed bottom-0 w-full bg-white border-t border-gray-100 pb-safe pt-2 px-6 flex justify-between items-end z-30 pb-4 shadow-[0_-5px_20px_rgba(0,0,0,0.03)]">
        <button @click="currentTab = 'inventario'" class="flex flex-col items-center gap-1 w-16 transition-colors" :class="currentTab === 'inventario' ? 'text-black' : 'text-gray-400'"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg><span class="text-[10px] font-bold">Stock</span></button>
        <button @click="currentTab = 'combos'" class="flex flex-col items-center gap-1 w-16 transition-colors" :class="currentTab === 'combos' ? 'text-black' : 'text-gray-400'"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg><span class="text-[10px] font-bold">Recetas</span></button>
        <div class="relative -top-5"><button class="w-14 h-14 bg-black rounded-full flex items-center justify-center text-white shadow-2xl hover:scale-105 transition transform"><svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg></button></div>
        <button @click="irAPlanificador()" class="flex flex-col items-center gap-1 w-16 transition-colors" :class="currentTab === 'planificador' ? 'text-black' : 'text-gray-400'"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg><span class="text-[10px] font-bold">Semana</span></button>
        <button @click="currentTab = 'ajustes'" class="flex flex-col items-center gap-1 w-16 transition-colors" :class="currentTab === 'ajustes' ? 'text-black' : 'text-gray-400'"><svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span class="text-[10px] font-bold">Ajustes</span></button>
    </nav>

</body>
</html>