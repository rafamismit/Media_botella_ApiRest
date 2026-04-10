export interface Order {
    'id': number,
    'total': number,
    'status': string,
    'delivery_address':string,
    'id_user': number,
    'created_at': string,
    'updated_at': string

    'message'?: string

    'user': {
        'id': number,
        'name': string,
        'phone': string,
        'email': string
    }
    
}