<x-mail::message>
# {{ $project->name }}

You have {{ $open }} open tasks in this project.

<x-mail::button :url="url('/projects/'.$project->id)">
Open project
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
