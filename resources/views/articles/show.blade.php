@extends('articles.layouts')


@section('content')
    <div class="container">
        <h1>Show Article</h1>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Title:</strong>
                            {{ $article->title }}

                        </div>

                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <strong>Content:</strong>
                            {{ $article->content }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection