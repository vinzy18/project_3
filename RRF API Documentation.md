RRF API Documentation


Helpdesk 3

- [GET] ictrequestform/show

Request

| Params    	 	    | Type          | Description               |
| ---        	 	    | ---           | ---                       |
| nik_requestor	 	    | ```string```  | NIK Requestor (Recruiter) |
| nik_new_emp 	        | ```string```  | NIK Employee Baru	        |

Response


- [POST] rrf/store

Request

| Params    	 	    | Type          | Description           |
| ---        	 	    | ---           | ---                   |
| rrf_id	 	        | ```integer``` | ID RRF  	    |
| requestor_nik	 	    | ```string```  | NIK SPV/Manager  	    |
| requestor_name 	    | ```string```  | Nama SPV/Manager 	    |
| dept_id    	 	    | ```integer``` | Department         	|
| loc_id  	 	        | ```integer``` | Lokasi Kerja          |
| project    	 	    | ```string```  | Project      		    |
| require_date   	    | ```date```    | Tanggal Tenggat	    |
| employement_status  	| ```string```  | Status Kontrak        |
| position    	 	    | ```string```  | Posisi yg dibutuhkan  |
| number_of_person    	| ```integer``` | Jumlah yg dibutuhkan  |




- [POST] ictrequestform/store

Request

| Params    	 	    | Type          | Description               |
| ---        	 	    | ---           | ---                       |
| nik_requestor	 	    | ```string```  | NIK Requestor  	        |
| nik_new_emp 	        | ```string```  | NIK Karyawan Baru 	    |
| name_new_emp    	 	| ```string```  | Nama Karyawan Baru        |
| dept_new_emp  	 	| ```string```  | Dept Kayawan Baru         |
| position_new_emp    	| ```string```  | Posisi Karyawan Baru      |
| phone_new_emp   	    | ```string```  | Phone Numb Karyawan Baru	|
| mobile_new_emp  	    | ```string```  | Mobile Numb Karyawan Baru |
