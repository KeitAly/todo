<!DOCTYPE html>
<html lang="en">
@extends('welcome')

@section('title', 'Utilisateur')

@section('content')
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
 Ajouter un administrateur
</button>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Ajouter un administrateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div class="container-scroller">
            <div class="container-fluid  full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                <div class="mx-auto">
                    <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <form class="pt-3"  id="registerForm" method="POST" action="{{ route('nouveauAdmin') }}">
                                @csrf

                                <!-- Champ Nom -->
                                <div class="form-group">
                                    <input type="text" name="name"
                                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                                        placeholder="Nom" value="{{ old('name') }}">
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Champ Email -->
                                <div class="form-group">
                                    <input type="email" name="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        placeholder="Email" value="{{ old('email') }}">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- <!-- Champ Rôle -->
                                <div class="form-group">
                                    <select name="role"
                                            class="form-control form-control-lg @error('role') is-invalid @enderror">
                                        <option value="">-- Choisir un rôle --</option>
                                        <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Administrateur</option>
                                        <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>Utilisateur</option>
                                    </select>
                                    @error('role')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div> --}}

                                <!-- Champ Mot de passe -->
                                <div class="form-group">
                                    <input type="password" name="password"
                                        class="form-control form-control-lg @error('password') is-invalid @enderror"
                                        placeholder="Mot de passe">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Confirmation mot de passe -->
                                <div class="form-group">
                                    <input type="password" name="password_confirmation"
                                        class="form-control form-control-lg"
                                        placeholder="Confirmer le mot de passe">
                                </div>

                                <div class="mt-3">
                                    <button type="submit"  class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        Enregistrer
                                    </button>
                                </div>
                            </form>


                    </div>
                </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
      </div>

    </div>
  </div>
</div>

<table id="myTable" class=" table table-striped table-hover table-bordered align-middle">
  <thead class="table-dark">
    <tr>
      <th>Nom</th>
      <th>Email</th>
      <th>admin</th>
      <th>confirmed</th>
    </tr>
  </thead>

</table>
@endsection
@push('scripts')
<script>
  $(document).ready(function() {
   $('#myTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('users.data') }}",
    columns: [
        { data: 'name', name: 'name' },
        { data: 'email', name: 'email' },
        { data: 'admin', name: 'admin' },
        { data: 'confirmed', name: 'confirmed' }
    ]
});
  });

  $(document).ready(function(){
    $('#registerForm').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: "{{ route('nouveauAdmin') }}",
             data: $(this).serialize() + '&role=admin',
            success: function(response){

                $.notify('Administrateur ajouté avec succès');
                $('#registerForm')[0].reset(); // Réinitialise le formulaire
            },
            error: function(xhr){
                var errors = xhr.responseJSON.errors;
                var errorMessages = '';
                $.each(errors, function(key, value){

                   $.notify(value[0]);
                });

            }
        });
    });
  })
</script>
@endpush

