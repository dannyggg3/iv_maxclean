<div class="row">


    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Datos de la empresa</h1>
                <!-- El resto del contenido de tu página aquí -->

                <!-- Mensajes de sesión -->
                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
            </div>

            <div class="card-body">

                <form>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ruc" class="col-form-label">Ruc:</label>
                                <input readonly type="text" class="form-control" wire:model="ruc">
                                @error('ruc')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">
                                <label for="razonSocial" class="col-form-label">Razón Social:</label>
                                <input readonly type="text" class="form-control" wire:model="razonSocial">
                                @error('razonSocial')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombreComercial" class="col-form-label">Nombre comercial:</label>
                                <input type="text" class="form-control" wire:model="nombreComercial">
                                @error('nombreComercial')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="direccion" class="col-form-label">Dirección:</label>
                                <input type="text" class="form-control" wire:model="direccion">
                                @error('direccion')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="obligadoContabilidad" class="col-form-label">Obligado a llevar
                                    contabilidad:</label>
                                <select class="form-control" wire:model="obligadoContabilidad">
                                    <option value="1">Si</option>
                                    <option value="0">No</option>
                                </select>
                                @error('obligadoContabilidad')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ambiente" class="col-form-label">ambiente:</label>

                                <select class="form-control" wire:model="ambiente">
                                    <option value="1">Pruebas</option>
                                    <option value="2">Producción</option>
                                </select>


                                @error('ambiente')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="correo" class="col-form-label">Correo:</label>
                                <input type="email" class="form-control" wire:model="correo">
                                @error('correo')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefono" class="col-form-label">Teléfono:</label>
                                <input type="text" class="form-control" wire:model="telefono">
                                @error('telefono')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="logo" class="col-form-label">Logo:</label>
                                <input type="file" class="form-control" wire:model="logo">
                                @error('logo')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="firmaElectronica" class="col-form-label">Firma electrónica:</label>
                                <input type="file" class="form-control" wire:model="firmaElectronica">
                                @error('firmaElectronica')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div> --}}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="claveFirma" class="col-form-label">Clave de la firma:</label>
                                    <input type="text" class="form-control" wire:model="claveFirma">
                                    @error('claveFirma')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="regimen" class="col-form-label">Régimen:</label>
                                <select class="form-control" wire:model="regimen">
                                    <option value="RIMPE">RIMPE</option>
                                    <option value="GENERAL">GENERAL</option>
                                </select>
                                @error('regimen')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- boton de guardar cambios --}}

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <button wire:click="editar" class="btn btn-primary" type="button">Guardar
                                    cambios</button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>
