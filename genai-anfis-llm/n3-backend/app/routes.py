from flask import Blueprint, request, jsonify
from app.models.anfis_model import AnfisModel
from app.services.anfis_service import AnfisService

api_bp = Blueprint('api', __name__)
anfis_model = AnfisModel()
anfis_service = AnfisService(anfis_model)

@api_bp.route('/', methods=['GET'])
def index():
    return jsonify({
        'status': 'success',
        'message': 'API is running'
    })

@api_bp.route('/prepare', methods=['POST'])
def prepare_model():
    try:
        data = request.get_json()

        if not data or 'source_type' not in data or 'source' not in data:
            return jsonify({
                'status': 'error',
                'message': 'Invalid request data'
            }), 400

        result = anfis_service.prepare_model(data['source_type'], data['source'])

        if result['status'] == 'error':
            return jsonify(result), 400

        return jsonify(result)

    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@api_bp.route('/status', methods=['GET'])
def get_status():
    result = anfis_service.get_model_status()
    return jsonify(result)

@api_bp.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()

        if not data:
            return jsonify({
                'status': 'error',
                'message': 'No input data provided'
            }), 400

        z_values = {}
        for i in range(1, 8):
            z_key = f'Z{i}'
            if z_key in data:
                try:
                    z_values[z_key] = float(data[z_key])
                except (ValueError, TypeError):
                    return jsonify({
                        'status': 'error',
                        'message': f'Invalid value for {z_key}'
                    }), 400

        result = anfis_service.predict_values(z_values)

        if result['status'] == 'error':
            return jsonify(result), 400

        return jsonify(result)

    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500

@api_bp.route('/predict-inverse', methods=['POST'])
def predict_inverse():
    try:
        data = request.get_json()

        if not data:
            return jsonify({
                'status': 'error',
                'message': 'No input data provided'
            }), 400

        torque_values = {}
        depth_values = {}

        for i in range(1, 8):
            torque_key = f'screwingtorque{i}'
            depth_key = f'screwingdepth{i}'

            if torque_key in data:
                try:
                    torque_values[torque_key] = float(data[torque_key])
                except (ValueError, TypeError):
                    return jsonify({
                        'status': 'error',
                        'message': f'Invalid value for {torque_key}'
                    }), 400

            if depth_key in data:
                try:
                    depth_values[depth_key] = float(data[depth_key])
                except (ValueError, TypeError):
                    return jsonify({
                        'status': 'error',
                        'message': f'Invalid value for {depth_key}'
                    }), 400

        result = anfis_service.predict_inverse_values(torque_values, depth_values)
        print(result)

        if result['status'] == 'error':
            return jsonify(result), 400

        return jsonify(result)

    except Exception as e:
        return jsonify({
            'status': 'error',
            'message': str(e)
        }), 500