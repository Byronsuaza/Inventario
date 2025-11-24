<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">
                    {{ __('Nuevo Movimiento de Stock') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">Registra una entrada, salida o ajuste de inventario</p>
            </div>
            <a href="{{ route('movimientos.index') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg shadow transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                {{ __('Volver') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('message'))
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md flex items-center mb-6 animate-fade-in" role="alert">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-neutral-200">
                <div class="bg-gradient-to-r from-success-50 to-success-100 px-6 py-4 border-b border-neutral-200">
                    <h3 class="text-lg font-semibold text-gray-900">Datos del Movimiento</h3>
                    <p class="text-sm text-gray-600 mt-1">Selecciona el producto y tipo de movimiento</p>
                </div>

                <div class="p-6">
                    <form wire:submit="save" class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" for="producto_id">
                                Producto <span class="text-red-500">*</span>
                            </label>
                            <select wire:model.live="producto_id" id="producto_id" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all text-sm">
                                <option value="">Seleccione un producto</option>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}">{{ $producto->codigo }} - {{ $producto->nombre }} (Stock: {{ $producto->stock_actual }})</option>
                                @endforeach
                            </select>
                            @error('producto_id') 
                                <p class="mt-1 text-xs text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            @if($productoSeleccionado)
                                <div class="mt-3 p-4 bg-gradient-to-r from-primary-50 to-secondary-50 rounded-lg border border-primary-200">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">Información del Stock</p>
                                            <div class="mt-2 space-y-1">
                                                <p class="text-sm text-gray-700">
                                                    <span class="font-medium">Stock actual:</span> 
                                                    <span class="font-semibold text-primary-600">{{ $productoSeleccionado->stock_actual }} {{ $productoSeleccionado->unidad_medida }}</span>
                                                </p>
                                                <p class="text-sm text-gray-700">
                                                    <span class="font-medium">Stock mínimo:</span> 
                                                    <span class="font-semibold text-gray-600">{{ $productoSeleccionado->stock_minimo }} {{ $productoSeleccionado->unidad_medida }}</span>
                                                </p>
                                            </div>
                                        </div>
                                        @if($productoSeleccionado->tieneBajoStock())
                                            <div class="flex-shrink-0">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                    ⚠️ Bajo Stock
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" for="tipo">
                                Tipo de Movimiento <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="tipo" id="tipo" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all text-sm">
                                <option value="entrada">Entrada</option>
                                <option value="salida">Salida</option>
                                <option value="ajuste">Ajuste</option>
                            </select>
                            @error('tipo') 
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" for="cantidad">
                                @if($tipo === 'ajuste')
                                    Nuevo Stock <span class="text-red-500">*</span>
                                @else
                                    Cantidad <span class="text-red-500">*</span>
                                @endif
                            </label>
                            <input type="number" wire:model="cantidad" id="cantidad" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all text-sm" placeholder="0">
                            @error('cantidad') 
                                <p class="mt-1 text-xs text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            @if($tipo === 'ajuste')
                                <p class="mt-2 text-xs text-gray-600 bg-yellow-50 border border-yellow-200 rounded-lg p-2">
                                    <span class="font-semibold">ℹ️ Nota:</span> El stock se establecerá directamente a este valor, sin sumar ni restar.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" for="motivo">
                                Motivo
                            </label>
                            <textarea wire:model="motivo" id="motivo" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all text-sm resize-none" placeholder="Ej: Compra, Venta, Ajuste de inventario, Pérdida..."></textarea>
                            @error('motivo') 
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2" for="observaciones">
                                Observaciones
                            </label>
                            <textarea wire:model="observaciones" id="observaciones" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all text-sm resize-none" placeholder="Observaciones adicionales..."></textarea>
                            @error('observaciones') 
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-gray-200">
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                {{ __('Registrar Movimiento') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
