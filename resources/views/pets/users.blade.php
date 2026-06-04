@extends('layouts.sidebar')
@section('title','Users')
@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
    <script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('#user_table').DataTable();
        });
    </script>
@endsection

@section('content')
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success! </strong> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error! </strong> {{ session('error') }}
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

    <div class="container table-responsive mb-3">
        <table class="table overflow-auto nowrap table-striped" id="user_table">
            <thead>
                <tr>
                    <th scope="col">N.</th>
                    <th scope="col" class="d-none">Id</th>
                    <th scope="col">Prenume</th>
                    <th scope="col">Nume</th>
                    <th scope="col">Email</th>
                    <th scope="col">Telefon</th>
                    <th scope="col">Adresă</th>
                    <th scope="col">Oraș</th>
                    <th scope="col">Județ</th>
                    <th scope="col">Cod Poștal</th>
                    <th scope="col">Acțiune</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0?>
                @foreach($users as $u)
                    @if($u->is_admin!=1)
                        <tr>
                            <?php $i++?>
                            <th scope="row">{{$i}}</th>
                            <td class="d-none">{{$u->id}}</td>
                            <td>{{$u->fname}}</td>
                            <td>{{$u->lname}}</td>
                            <td>{{$u->email}}</td>
                            <td>{{$u->phone}}</td>
                            <td>{{$u->street}}</td>
                            <td>{{$u->city}}</td>
                            <td>{{$u->province}}</td>
                            <td>{{$u->postal_code}}</td>
                            <td class="d-flex">
                                <form action="{{route('users.destroy', ['id' => $user->id])}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{$u->id}}"> 
                                    <button type="submit" class="btn btn-danger" title="Delete">Șterge</button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script src="{{asset('/js/validation.js')}}"></script>
    <script src="{{asset('/js/users.js')}}"></script>
@endsection
