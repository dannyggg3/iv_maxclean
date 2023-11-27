<div class="authincation h-100">

    <div wire:loading.flex class="loading-overlay" wire:target="recuperar,login">
        <div class="spinner"></div>
    </div>

    <div class="container-fluid h-100">
        <div class="row h-100">
            <div class="col-lg-6 col-md-12 col-sm-12 mx-auto align-self-center">



                <div class="login-form">
                    <div class="text-center">
                        <h3 class="title">Maxclean</h3>
                        <p>Inicia sesión con tu cuenta</p>
                    </div>
                    <form action="index.html">
                        <div class="mb-4">
                            <label class="mb-1 text-dark">Email</label>
                            <input type="email" wire:model="email" class="form-control form-control"
                                value="admin@example.com">
                            @error('email')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4 position-relative">
                            <label class="mb-1 text-dark">Clave</label>
                            <input type="password" wire:model="password" id="dz-password" class="form-control"
                                value="123456">
                            @error('password')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                            <span class="show-pass eye">

                                <i class="fa fa-eye-slash"></i>
                                <i class="fa fa-eye"></i>

                            </span>
                        </div>
                        <div class="form-row d-flex justify-content-between mt-4 mb-2">
                            <div class="mb-4">
                                <a style="cursor: pointer;" wire:click="openModal()"
                                    class="btn-link text-primary">Olvidaste tu clave?</a>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                @if (session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                                @endif
                                @if (session()->has('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <button type="button" wire:click.prevent="login"
                                class="btn btn-primary btn-block">Ingresar</button>
                        </div>

                    </form>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="pages-left h-100">
                    <div class="login-content">
                        <p>Bienvenido a Maxclean - Sistema de inventario y facturación.</p>
                    </div>
                    <div class="login-media text-center pt-5 pb-5 mb-5">
                        <img src="imagenes/maxclean.jpeg" alt="">
                    </div>
                    <br>
                    <br>
                    <br>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCrearEditar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        wire:ignore.self>
        <div class="modal-dialog modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recuperar clave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        <div class="mb-3">
                            <label for="emailRecupera" class="col-form-label">Ingrese su correo:</label>
                            <input type="email" class="form-control" wire:model="emailRecupera">
                            @error('emailRecupera')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button wire:click="closeModal()" type="button" class="btn btn-secondary"
                        data-dismiss="modal">Cerrar</button>
                    <button wire:click="recuperar()" type="button" class="btn btn-primary">Enviar</button>
                </div>
            </div>
        </div>
    </div>


</div>

<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('openModal', () => {
            new bootstrap.Modal(document.getElementById('modalCrearEditar')).show();
        });

        window.livewire.on('closeModal', () => {
            bootstrap.Modal.getInstance(document.getElementById('modalCrearEditar')).hide();
        });
    });
</script>
