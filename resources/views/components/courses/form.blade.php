@props(['course'])

<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" type="number" label="Duration (In Weeks)" :value="$course->duration" />

<x-form-input name="fee" label="Fee" :value="$course->fee" type="number" step="0.01" />

<x-form-select
    name="difficulty"
    label="Difficulty"
    placeholder="Select difficulty"
    :options="['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard']"
    :value="$course->difficulty ?? ''"
    required />