// <tr>
            //     <td><input onclick="addChecked(this);" name="box[]" id="box" data-name="{{ $worker ->worker_name }}" data-employeement="{{ $worker ->worker_status }}" data-workerid="{{ $worker ->id }}" data-residencestatus="{{ $worker ->residence_status ->residence_status_name }}" data-askingsallary="{{ $worker ->worker_detail ->asking_sallary }}" data-currentsalary="{{ $worker ->worker_detail ->current_salary }}" data-potition="{{ $worker ->worker_detail ->potition->postion_name }}" data-nationality="{{ $worker ->worker_detail ->nationality->nationality_name }}" {{ in_array($worker ->id, $list_ids) ? 'checked' : '' }} type="checkbox" class="box"  value="{{$worker ->id}}"></td>
            //     <td>{{ $worker ->worker_name }}</td>
            //     <td>{{ $worker ->worker_detail ->nationality->nationality_name }}</td>
            //     <td>{{ $worker ->worker_detail ->potition->postion_name }}</td>
            //     <td>{{ $worker ->worker_detail ->current_salary }}</td>
            //     <td>{{ $worker ->worker_detail ->asking_sallary }}</td>
            //     <td>{{ $worker ->residence_status ->residence_status_name }}</td>
            // </tr>