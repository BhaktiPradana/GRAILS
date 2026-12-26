import os
from app import create_app

app = create_app()

if __name__ == '__main__':
    with app.app_context():
        from app.models.anfis_model import AnfisModel

        anfis_model = AnfisModel()
        anfis_model.initialize()

        debug_mode = os.getenv("FLASK_DEBUG", "false").lower() == "true"
        app.run(host="0.0.0.0", port=int(os.getenv("PORT", "5000")), debug=debug_mode)

