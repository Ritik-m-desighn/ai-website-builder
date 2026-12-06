# Technical Decisions

## 1. Technology Choices

- **Laravel:** Used for routing, controllers, validation, database access, file handling, and server-rendered pages.
- **MySQL:** Stores business profiles, uploaded-file metadata, and generated website data.
- **Blade and Tailwind CSS:** Used to build the business creation, builder, editor, and preview interfaces.
- **Google Gemini:** Used to generate website content and regenerate individual sections.

## 2. Application Design

- Business information and uploaded files are associated with a business record.
- Generated website content is stored as structured data rather than as separate hard-coded pages.
- A website can be edited before publication.
- Publishing changes the website status and makes it available through a public slug.
- Unpublishing returns the website to draft status.

## 3. Source Handling and Accuracy

- The application accepts business links and uploaded documents as information sources.
- Website content fetching includes URL and private-network checks to reduce SSRF risks.
- PDF, CSV, and XLSX files have text-extraction services.
- Uploaded images are stored, but image understanding is not implemented.
- AI prompts instruct the model not to invent business facts.
- External research results and source references are retained when returned by the research service.
- If external research fails, the application records that research is unavailable rather than treating missing research as verified information.

## 4. Trade-offs and Limitations

- AI generation depends on Gemini API availability and quota.
- Research may not return source references when the external service is unavailable.
- The application does not yet provide a complete human verification workflow for conflicting business information.
- Duplicate business names and ambiguous business identities need stronger handling.
- Public URLs on the local development server are not accessible over the public internet.
- Production deployment, monitoring, and operational hardening remain necessary.

## 5. Scope Decisions

The implementation prioritizes the main workflow:

1. Enter business information.
2. Upload supporting documents.
3. Generate website content.
4. Edit or regenerate sections.
5. Preview the result.
6. Publish or unpublish the website.

Advanced image understanding and production deployment were not included in the current implementation.

## 6. Next Improvements

- Improve business identity verification and duplicate detection.
- Add explicit handling for conflicting source information and user confirmation.
- Improve source attribution and verification in generated content.
- Add image analysis for uploaded business photos.
- Add stronger automated tests for uploads, extraction, editing, and publishing.
- Deploy the application and configure a production database and storage.
- Improve security, logging, and error monitoring.