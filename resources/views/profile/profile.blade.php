@extends('layouts.access')

@section('page-css')
<style>
    .nolly-contributor-profile {
        padding: 32px 16px 56px;
    }
    .nolly-contributor-profile-inner {
        max-width: 760px;
        margin: 0 auto;
    }
    .nolly-contributor-profile .card-profile {
        margin: 0;
        padding: 24px;
    }
    .nolly-contributor-profile .card-avatar {
        width: 128px;
        height: 128px;
        margin: 0 auto;
    }
    .nolly-contributor-profile .card-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .nolly-contributor-profile .card-body {
        padding: 16px 0 0;
    }
    .nolly-contributor-profile .card-title {
        color: #fff;
        font-size: clamp(24px, 3vw, 30px);
        margin: 0 0 12px;
    }
    .nolly-contributor-biography {
        color: #e4e6e9;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }
    .nolly-contributor-biography :last-child {
        margin-bottom: 0;
    }
    #content-pro.nolly-contributor-filmography {
        padding: 28px 0 0;
    }
    .nolly-contributor-filmography h2 {
        margin: 0 0 20px;
        color: #fff;
        text-align: center;
        font-size: clamp(21px, 2.5vw, 26px);
        font-weight: 700;
    }
    .nolly-contributor-films {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px 16px;
    }
    .nolly-contributor-film {
        width: 196px;
        max-width: calc((100% - 16px) / 2);
        min-width: 0;
    }
    .nolly-contributor-film .progression-studios-video-feaured-image {
        aspect-ratio: 2 / 3;
        overflow: hidden;
    }
    .nolly-contributor-film .progression-studios-video-feaured-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .nolly-contributor-film .nollyflix-card-title {
        white-space: normal;
        text-align: center;
    }
    @media (max-width: 575px) {
        .nolly-contributor-profile {
            padding-top: 20px;
        }
        .nolly-contributor-profile .card-profile {
            padding: 18px 14px;
        }
    }
</style>
@endsection

@section('content')
@include('includes.searching')

@php($fullName = trim($user->fullname()))
<section class="section-content nolly-contributor-profile">
    <div class="nolly-contributor-profile-inner">
        <div class="card card-profile text-center card-plain">
            <div class="card-avatar">
                <img class="img" src="{{ $user->m_path() }}" alt="{{ $fullName }}">
            </div>
            <div class="card-body">
                <h1 class="card-title">{{ $fullName }}</h1>
                @if($user->description)
                    <div class="nolly-contributor-biography">{!! $user->description !!}</div>
                @endif
            </div>
        </div>

        <section id="content-pro" class="nolly-contributor-filmography" aria-labelledby="contributor-titles">
            <h2 id="contributor-titles">{{ $user->type === 'casts' ? "Titles {$fullName} is in" : "Titles by {$fullName}" }}</h2>
            <div class="nolly-contributor-films">
                @forelse($user->profile_videos as $video)
                    @php($movieUrl = route('browse.user.show', ['video' => $video, 'user' => $user]))
                    <div class="item nolly-contributor-film">
                        <div class="progression-studios-video-index-container">
                            <a href="{{ $movieUrl }}">
                                <div class="progression-studios-video-feaured-image">
                                    <img src="{{ $video->tn_poster }}" alt="{{ $video->title }}" loading="lazy">
                                </div>
                                <div class="progression-video-index-content" aria-hidden="true"></div>
                                <div class="video-index-border-hover" aria-hidden="true"></div>
                            </a>
                            <div class="d-flex position-absolute links-section flex-column justify-content-center">
                                <div class="mx-auto buy-rent-links">
                                    @include('partials.links', ['profile_user' => $user])
                                </div>
                            </div>
                        </div>
                        <a class="nollyflix-card-details" href="{{ $movieUrl }}">
                            <span class="nollyflix-card-title">{{ $video->title }}</span>
                        </a>
                    </div>
                @empty
                    <p class="text-center mb-0">No videos for {{ $fullName }}</p>
                @endforelse
            </div>
        </section>
    </div>
</section>

@include('includes.search')
@endsection
