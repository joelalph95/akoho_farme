<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InputResource;
use App\Models\Input;

class InputController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Input::class);

        return InputResource::collection(Input::query()->orderBy('name')->paginate(30));
    }

    public function show(Input $input): InputResource
    {
        $this->authorize('view', $input);

        return new InputResource($input);
    }
}
