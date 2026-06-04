@extends('layouts.sidebar')
@section('title','Profile')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --secondary-pink: #FFB6C1;
            --dark-pink: #C71585;
            --light-pink: #FFF0F5;
        }
        
        
        
        .profile-container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            padding: 2.5rem;
            position: relative;
            z-index: 2;
            margin-bottom: 2rem;
            /* Adaugă aceste linii: */
            /* max-width: 2000px;       Limitează lățimea */
            margin-left: auto;      /* Centrare orizontală */
            margin-right: auto;
            width: 100%;           /* Asigură adaptabilitatea */
        }
        
        .profile-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }
        
        .profile-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .profile-img-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--light-pink);
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.2);
        }
        
        .upload-btn {
            background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
            border: none;
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        
        .upload-btn:hover {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink));
            transform: translateY(-2px);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-pink);
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.8rem 1rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
        }
        
        .btn-edit {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
            color: white;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
        }
        
        .btn-edit:hover {
            background-color: var(--dark-pink);
            border-color: var(--dark-pink);
            color: white;
        }
        
        .pets-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .pet-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(199, 21, 133, 0.1);
            margin-bottom: 2rem;
            transition: all 0.3s ease;
            border: none;
        }
        
        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(199, 21, 133, 0.2);
        }
        
        .pet-img {
            height: 200px;
            object-fit: cover;
        }
        
        .pet-name {
            color: var(--dark-pink);
            font-weight: 700;
        }
        
        .pet-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-available {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .status-adopted {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        
        .pet-detail {
            color: #555;
            font-size: 0.9rem;
        }
        
        .action-icon {
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .edit-icon {
            color: var(--primary-pink);
        }
        
        .edit-icon:hover {
            color: var(--dark-pink);
            transform: scale(1.1);
        }
        
        .delete-icon {
            color: #dc3545;
        }
        
        .delete-icon:hover {
            transform: scale(1.1);
        }
        
        .no-pets {
            text-align: center;
            padding: 2rem;
            color: var(--dark-pink);
        }
        
        .btn-add-pet {
            background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            margin-top: 1rem;
        }
        
        .btn-add-pet:hover {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink));
            color: white;
        }
        
        @media (max-width: 768px) {
            .profile-title {
                font-size: 1.8rem;
            }
            
            .profile-container {
                padding: 1.5rem;
            }
            
            .pet-img {
                height: 150px;
            }
        }
    </style>
@endsection

@section('content')
<section class="profile-hero">
    <div class="container">
        <!-- Profile Section -->
        <div class="profile-container">
            <div class="d-flex align-items-center mb-4">
                <h1 class="profile-title">Profil</h1>
            </div>
            
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success! </strong>Profilul a fost actualizat
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0 text-danger">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <form action="{{ route('profile.update') }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('patch')
                
                <div class="profile-img-container">
                    <img src="{{asset('uploads/'.$user->image)}}" class="profile-img" id="profile-preview">
                    <div class="mt-3">
                        <label for="image-input" class="upload-btn">
                            <i class="fas fa-camera me-2"></i>Schimbă imaginea
                        </label>
                        <input type="file" name="image" id="image-input" accept="image/*" style="display: none;">
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="lname" class="form-label">Nume</label>
                        <input type="text" class="form-control" id="lname" name="lname" value="{{$user->lname}}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="fname" class="form-label">Prenume</label>
                        <input type="text" class="form-control" id="fname" name="fname" value="{{$user->fname}}" readonly>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" value="{{$user->email}}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Telefon</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{$user->phone}}" readonly>
                    </div>
                    
                    <div class="col-12">
                        <label for="street" class="form-label">Adresa</label>
                        <input type="text" class="form-control" id="street" name="street" value="{{$user->street}}" readonly>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="city" class="form-label">Oraș</label>
                        <input type="text" class="form-control" id="city" name="city" value="{{$user->city}}" readonly>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="province" class="form-label">Județ</label>
                        <select class="form-select" id="province" name="province" disabled>
                            <option value="">-- Selectează județul --</option>
                            <option value="Alba" {{ $user->province == 'Alba' ? 'selected' : '' }}>Alba</option>
                            <option value="Arad" {{ $user->province == 'Arad' ? 'selected' : '' }}>Arad</option>
                            <option value="Argeș" {{ $user->province == 'Argeș' ? 'selected' : '' }}>Argeș</option>
                            <option value="Bacău" {{ $user->province == 'Bacău' ? 'selected' : '' }}>Bacău</option>
                            <option value="Bihor" {{ $user->province == 'Bihor' ? 'selected' : '' }}>Bihor</option>
                            <option value="Bistrița-Năsăud" {{ $user->province == 'Bistrița-Năsăud' ? 'selected' : '' }}>Bistrița-Năsăud</option>
                            <option value="Botoșani" {{ $user->province == 'Botoșani' ? 'selected' : '' }}>Botoșani</option>
                            <option value="Brașov" {{ $user->province == 'Brașov' ? 'selected' : '' }}>Brașov</option>
                            <option value="Brăila" {{ $user->province == 'Brăila' ? 'selected' : '' }}>Brăila</option>
                            <option value="București" {{ $user->province == 'București' ? 'selected' : '' }}>București</option>                            
                            <option value="Buzău" {{ $user->province == 'Buzău' ? 'selected' : '' }}>Buzău</option>
                            <option value="Caraș-Severin" {{ $user->province == 'Caraș-Severin' ? 'selected' : '' }}>Caraș-Severin</option>
                            <option value="Călărași" {{ $user->province == 'Călărași' ? 'selected' : '' }}>Călărași</option>
                            <option value="Cluj" {{ $user->province == 'Cluj' ? 'selected' : '' }}>Cluj</option>
                            <option value="Constanța" {{ $user->province == 'Constanța' ? 'selected' : '' }}>Constanța</option>
                            <option value="Covasna" {{ $user->province == 'Covasna' ? 'selected' : '' }}>Covasna</option>
                            <option value="Dâmbovița" {{ $user->province == 'Dâmbovița' ? 'selected' : '' }}>Dâmbovița</option>
                            <option value="Dolj" {{ $user->province == 'Dolj' ? 'selected' : '' }}>Dolj</option>
                            <option value="Galați" {{ $user->province == 'Galați' ? 'selected' : '' }}>Galați</option>
                            <option value="Giurgiu" {{ $user->province == 'Giurgiu' ? 'selected' : '' }}>Giurgiu</option>
                            <option value="Gorj" {{ $user->province == 'Gorj' ? 'selected' : '' }}>Gorj</option>
                            <option value="Harghita" {{ $user->province == 'Harghita' ? 'selected' : '' }}>Harghita</option>
                            <option value="Hunedoara" {{ $user->province == 'Hunedoara' ? 'selected' : '' }}>Hunedoara</option>
                            <option value="Ialomița" {{ $user->province == 'Ialomița' ? 'selected' : '' }}>Ialomița</option>
                            <option value="Iași" {{ $user->province == 'Iași' ? 'selected' : '' }}>Iași</option>
                            <option value="Ilfov" {{ $user->province == 'Ilfov' ? 'selected' : '' }}>Ilfov</option>
                            <option value="Maramureș" {{ $user->province == 'Maramureș' ? 'selected' : '' }}>Maramureș</option>
                            <option value="Mehedinți" {{ $user->province == 'Mehedinți' ? 'selected' : '' }}>Mehedinți</option>
                            <option value="Mureș" {{ $user->province == 'Mureș' ? 'selected' : '' }}>Mureș</option>
                            <option value="Neamț" {{ $user->province == 'Neamț' ? 'selected' : '' }}>Neamț</option>
                            <option value="Olt" {{ $user->province == 'Olt' ? 'selected' : '' }}>Olt</option>
                            <option value="Prahova" {{ $user->province == 'Prahova' ? 'selected' : '' }}>Prahova</option>
                            <option value="Satu Mare" {{ $user->province == 'Satu Mare' ? 'selected' : '' }}>Satu Mare</option>
                            <option value="Sălaj" {{ $user->province == 'Sălaj' ? 'selected' : '' }}>Sălaj</option>
                            <option value="Sibiu" {{ $user->province == 'Sibiu' ? 'selected' : '' }}>Sibiu</option>
                            <option value="Suceava" {{ $user->province == 'Suceava' ? 'selected' : '' }}>Suceava</option>
                            <option value="Teleorman" {{ $user->province == 'Teleorman' ? 'selected' : '' }}>Teleorman</option>
                            <option value="Timiș" {{ $user->province == 'Timiș' ? 'selected' : '' }}>Timiș</option>
                            <option value="Tulcea" {{ $user->province == 'Tulcea' ? 'selected' : '' }}>Tulcea</option>
                            <option value="Vaslui" {{ $user->province == 'Vaslui' ? 'selected' : '' }}>Vaslui</option>
                            <option value="Vâlcea" {{ $user->province == 'Vâlcea' ? 'selected' : '' }}>Vâlcea</option>
                            <option value="Vrancea" {{ $user->province == 'Vrancea' ? 'selected' : '' }}>Vrancea</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="postal-code" class="form-label">Cod poștal</label>
                        <input type="text" class="form-control" id="postal-code" name="postal_code" value="{{$user->postal_code}}" readonly>
                    </div>
                    
                    <div class="col-12 mt-4">
                        <button type="button" class="btn btn-edit me-2" id="editBtn">Editează</button>
                        <button type="button" class="btn btn-outline-secondary me-2" id="cancelBtn" style="display:none;">Renunță</button>
                        <button type="submit" class="btn btn-success" id="saveBtn" style="display:none;">Salvează</button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Pets Section -->
        <div class="profile-container">
            <h2 class="pets-title">Animale adăugate</h2>
            
            @if($pets->isEmpty())
                <div class="no-pets">
                    <h4>Nu ai adăugat animale pentru adopție</h4>
                    <a href="/add-pet" class="btn btn-add-pet">
                        <i class="fas fa-plus me-2"></i>Adaugă un Animal
                    </a>
                </div>
            @else
                <div class="row">
                    @foreach($pets as $pet)
                        <div class="col-lg-6">
                            <div class="pet-card card mb-4">
                                <div class="row g-0">
                                    <div class="col-md-5">
                                        <img src="{{asset('uploads/'.$pet->pet_image)}}" class="img-fluid pet-img w-100 h-100" alt="{{$pet->pet_name}}">
                                    </div>
                                    <div class="col-md-7">
                                        <div class="card-body position-relative">
                                            <div class="position-absolute top-0 end-0 mt-2 me-2">
                                                <i class="fas fa-edit edit-icon action-icon me-2" 
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#editModal"
                                                   data-id="{{ $pet->id }}"
                                                   data-name="{{ $pet->pet_name }}"
                                                   data-age="{{ $pet->age }}"
                                                   data-gender="{{ $pet->gender }}"
                                                   data-characteristics="{{ $pet->characteristics->pluck('characteristic')->implode(',') }}"
                                                   data-coat="{{ $pet->coat_length }}"
                                                   data-color="{{ $pet->color }}"
                                                   data-status="{{ $pet->is_adopted }}"
                                                   data-description="{{ $pet->description }}"></i>
                                               
                                                <form action="{{ route('profile.pet-delete') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('delete')
                                                    <input type="hidden" name="pet_id" value="{{$pet->id}}">
                                                    <button type="submit" class="border-0 bg-transparent p-0">
                                                        <i class="fas fa-trash delete-icon action-icon"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            
                                            <h5 class="card-title pet-name">{{$pet->pet_name}}</h5>
                                            
                                            <span class="pet-status {{$pet->is_adopted ? 'status-adopted' : 'status-available'}}">
                                                {{$pet->is_adopted ? 'Adoptat' : 'Disponibil'}}
                                            </span>
                                            
                                            <div class="mt-3">
                                                <p class="pet-detail mb-1"><i class="fas fa-paw me-2"></i>Vârstă: {{$pet->age}}</p>
                                                <p class="pet-detail mb-1"><i class="fas fa-venus-mars me-2"></i>Gen: {{$pet->gender}}</p>
                                                <p class="pet-detail mb-1"><i class="fas fa-ruler-combined me-2"></i>Blană: {{$pet->coat_length}}</p>
                                                <p class="pet-detail mb-1"><i class="fas fa-map-marker-alt me-2"></i>{{$user->city}}</p>
                                                <p class="pet-detail mb-1"><i class="fas fa-star me-2"></i>
                                                    @foreach($pet->characteristics as $key=>$c)
                                                        {{$c->characteristic}}@if(!$loop->last), @endif
                                                    @endforeach
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Edit Pet Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="color: var(--dark-pink); font-weight: 700;">Editează Animal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" action="{{ route('profile.pet-update') }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('patch')
                <div class="modal-body row g-3">
                    <input type="hidden" name="idEdit" id="idEdit">
                    
                    <div class="col-md-12 text-center">
                        <div class="profile-img-container mb-3">
                            <img id="pet-image-preview" src="" class="profile-img">
                        </div>
                        <label for="pet-image-input" class="upload-btn">
                            <i class="fas fa-camera me-2"></i>Schimbă imaginea
                        </label>
                        <input type="file" name="image" id="pet-image-input" accept="image/*" style="display: none;">
                    </div>
                    
                    <div class="col-md-12">
                        <label for="petnameEdit" class="form-label">Nume animal</label>
                        <input type="text" class="form-control" id="petnameEdit" name="petnameEdit">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="ageEdit" class="form-label">Vărstă</label>
                        <select id="ageEdit" class="form-select" name="ageEdit">
                            @foreach($ages as $age)
                                <option value="{{$age}}">{{$age}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Gen</label>
                        <div>
                            @foreach($genders as $gender)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genderEdit" id="edit-{{$gender}}" value="{{$gender}}">
                                    <label class="form-check-label" for="edit-{{$gender}}">{{$gender}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label">Caracteristici</label>
                        <div class="d-flex flex-wrap">
                            @foreach($characteristics as $characteristic)
                                <div class="form-check me-3 mb-2">
                                    <input class="form-check-input" type="checkbox" name="characteristic[]" id="edit-{{$characteristic}}" value="{{$characteristic}}">
                                    <label class="form-check-label" for="edit-{{$characteristic}}">{{$characteristic}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="coatEdit" class="form-label">Lungime blăniță</label>
                        <select id="coatEdit" class="form-select" name="coatEdit">
                            @foreach($coat_lengths as $coat)
                                <option value="{{$coat}}">{{$coat}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="statusEdit" id="edit-adopted" value="1">
                                <label class="form-check-label" for="edit-adopted">Adoptat</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="statusEdit" id="edit-not-adopted" value="0">
                                <label class="form-check-label" for="edit-not-adopted">Disponibil</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <label for="colorEdit" class="form-label">Informații medicale</label>
                        <textarea class="form-control" name="colorEdit" id="colorEdit" rows="3"></textarea>
                    </div>
                    
                    <div class="col-md-12">
                        <label for="descriptionEdit" class="form-label">Descriere</label>
                        <textarea class="form-control" name="descriptionEdit" id="descriptionEdit" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Închide</button>
                    <button type="submit" class="btn btn-primary">Actualizează</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
    <script>
        // Profile image preview
        document.getElementById('image-input').addEventListener('change', function(e) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('profile-preview').src = event.target.result;
            };
            reader.readAsDataURL(e.target.files[0]);
        });
        
        // Pet image preview in modal
        document.getElementById('pet-image-input').addEventListener('change', function(e) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('pet-image-preview').src = event.target.result;
            };
            reader.readAsDataURL(e.target.files[0]);
        });
        
        // Edit profile fields
        document.getElementById('editBtn').addEventListener('click', function() {
            const fields = ['lname', 'fname', 'phone', 'street', 'city', 'province', 'postal-code'];
            fields.forEach(field => {
                const element = document.getElementById(field);
                element.readOnly = false;
                if (field === 'province') {
                    element.disabled = false;
                }
            });
            
            document.getElementById('cancelBtn').style.display = 'inline-block';
            document.getElementById('saveBtn').style.display = 'inline-block';
            this.style.display = 'none';
        });
        
        document.getElementById('cancelBtn').addEventListener('click', function() {
            const fields = ['lname', 'fname', 'phone', 'street', 'city', 'province', 'postal-code'];
            fields.forEach(field => {
                const element = document.getElementById(field);
                element.readOnly = true;
                if (field === 'province') {
                    element.disabled = true;
                }
            });
            
            document.getElementById('editBtn').style.display = 'inline-block';
            document.getElementById('cancelBtn').style.display = 'none';
            document.getElementById('saveBtn').style.display = 'none';
        });
        
        // Pet edit modal functionality
        document.querySelectorAll('.edit-icon').forEach(icon => {
            icon.addEventListener('click', function() {
                const petId = this.getAttribute('data-id');
                const petName = this.getAttribute('data-name');
                const petAge = this.getAttribute('data-age');
                const petGender = this.getAttribute('data-gender');
                const petCharacteristics = this.getAttribute('data-characteristics').split(',');
                const petCoat = this.getAttribute('data-coat');
                const petColor = this.getAttribute('data-color');
                const petStatus = this.getAttribute('data-status');
                const petDescription = this.getAttribute('data-description');
                const petImage = "{{asset('uploads/')}}/" + petId + ".jpg"; // Adjust based on your image naming
                
                document.getElementById('idEdit').value = petId;
                document.getElementById('petnameEdit').value = petName;
                document.getElementById('ageEdit').value = petAge;
                document.getElementById('coatEdit').value = petCoat;
                document.getElementById('colorEdit').value = petColor;
                document.getElementById('descriptionEdit').value = petDescription;
                document.getElementById('pet-image-preview').src = petImage;
                
                // Set gender
                document.querySelectorAll('input[name="genderEdit"]').forEach(radio => {
                    radio.checked = (radio.value === petGender);
                });
                
                // Set status
                document.querySelectorAll('input[name="statusEdit"]').forEach(radio => {
                    radio.checked = (radio.value === petStatus);
                });
                
                // Set characteristics
                document.querySelectorAll('input[name="characteristic[]"]').forEach(checkbox => {
                    checkbox.checked = petCharacteristics.includes(checkbox.value);
                });
            });
        });
    </script>
@endsection