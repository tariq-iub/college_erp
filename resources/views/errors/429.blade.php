@extends('errors::minimal')

@section('title', __('Too Many Requests'))
@section('code', '429')
@section('message', __('Too many requests'))
@section('description', __('Too many requests were received in a short period. Please wait a moment before trying again.'))
