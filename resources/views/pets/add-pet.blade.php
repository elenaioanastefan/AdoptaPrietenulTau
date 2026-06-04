@extends('layouts.sidebar')
@section('title','Add Pet')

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
        
        
        
        .add-pet-container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(199, 21, 133, 0.1);
            padding: 2.5rem;
            position: relative;
            z-index: 2;
            max-width: 900px;
            margin: 0 auto 2rem;
        }
        
        .add-pet-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .add-pet-title::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-pink);
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.8rem 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 157, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--dark-pink), var(--primary-pink));
            transform: translateY(-2px);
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
        
        .form-check-input:checked {
            background-color: var(--primary-pink);
            border-color: var(--primary-pink);
        }
        
        @media (max-width: 768px) {
            .add-pet-container {
                padding: 1.5rem;
                margin: 0 15px 2rem;
            }
            
            .add-pet-title {
                font-size: 1.8rem;
            }
        }
    </style>
@endsection

@section('content')
<section class="add-pet-hero">
    <div class="container">
        <div class="add-pet-container">
            @if (session('status') == 'pet-added')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Succes! </strong>Animalul a fost adăugat.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <div class="d-flex align-items-center mb-4">
                <h1 class="add-pet-title">Adaugă un animal</h1>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0 text-danger">{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <form action="{{ route('add-pet.store') }}" enctype="multipart/form-data" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{$user->id}}" />
                
                <div class="profile-img-container">
                    <img id="pet-image-preview" src="{{ asset('uploads/default-pet.jpg') }}" class="profile-img">
                    <div class="mt-3">
                        <label for="image-input" class="upload-btn">
                            <i class="fas fa-camera me-2"></i>Alege o imagine
                        </label>
                        <input type="file" name="pet_image" id="image-input" accept="image/*" style="display: none;">
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="pet_name" class="form-label">Nume animal</label>
                        <input type="text" class="form-control" id="pet_name" name="pet_name" value="{{old('pet_name')}}">
                    </div>
                    
                    <div class="col-md-12">
                        <label for="age" class="form-label">Vârstă</label>
                        <select id="age" class="form-select" name="age">
                            @foreach($age as $a)
                                <option {{ old('age') == $a ? "selected" : "" }}>{{$a}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label">Gen</label>
                        <div>
                            @foreach($gender as $g)
                                <div class="form-check form-check-inline">
                                    <input type="radio" class="form-check-input" id="{{$g}}" name="gender" value="{{$g}}" {{(old('gender') == $g) ? 'checked' : ''}}>
                                    <label for="{{$g}}" class="form-check-label">{{$g}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <label class="form-label">Caracteristici</label>
                        <div class="d-flex flex-wrap">
                            @foreach($characteristics as $c)
                                <div class="form-check me-3 mb-2">
                                    <input class="form-check-input" type="checkbox" id="{{$c}}" name="characteristic[]" value="{{$c}}" {{ (is_array(old('characteristic')) && in_array($c, old('characteristic'))) ? 'checked' : '' }}>                                    <label class="form-check-label" for="{{$c}}">{{$c}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="animalType" class="form-label">Specie</label>
                        <select id="animalType" class="form-select" name="animalType">
                            @foreach($animal_type as $animal)
                                <option {{ old('animalType') == $animal ? "selected" : "" }}>{{$animal}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label for="coat" class="form-label">Lungime blăniță</label>
                        <select id="coat" class="form-select" name="coat">
                            @foreach($coat as $c)
                                <option {{ old('coat') == $c ? "selected" : "" }}>{{$c}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-12">
                        <label for="color" class="form-label">Informații medicale</label>
                        <textarea class="form-control" placeholder="Adauga informațiile medicale" name="color" id="color" rows="4">{{Request::old('color')}}</textarea>
                    </div>
                    
                    <div class="col-md-12">
                        <label for="description" class="form-label">Descriere</label>
                        <textarea class="form-control" placeholder="Adauga o descriere" name="description" id="description" rows="4">{{Request::old('description')}}</textarea>
                    </div>
                    
                    <div class="col-12 text-center mt-4">
                        <button type="submit" class="btn btn-primary px-5" id="add-pet">
                            <i class="fas fa-plus-circle me-2"></i>Adaugă animal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview imagine încărcată
        document.getElementById('image-input').addEventListener('change', function(e) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('pet-image-preview').src = event.target.result;
            };
            reader.readAsDataURL(e.target.files[0]);
        });
        
        // Toggle sidebar
        document.getElementById('sideBarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
@endsection