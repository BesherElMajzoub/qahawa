@extends('layouts.main')

@section('title', $seo['title'] ?? 'مدونة الضيافة والقهوة بالرياض')
@section('meta_description', $seo['description'] ?? 'نصائح عن تنظيم الضيافة والقهوة العربية في الرياض.')
@section('canonical', $seo['canonical'] ?? url('/blog'))
